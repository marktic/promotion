<?php

declare(strict_types=1);

namespace Marktic\Promotion\PromotionCodes\Generator\Codes;

use Marktic\Promotion\PromotionCodes\Exceptions\CodeGenerationException;
use Marktic\Promotion\PromotionCodes\Generator\Instruction\CodeGeneratorInstruction;
use Marktic\Promotion\PromotionCodes\Generator\Instruction\CodeGeneratorInstructionInterface;
use Marktic\Promotion\PromotionCodes\Models\PromotionCodesRepositoryInterface;
use Marktic\Promotion\Utility\PromotionModels;

class UniqueCodeGenerator
{
    /**
     * Stop after this many rounds in a row without a single free code.
     */
    protected const MAX_FAILED_ROUNDS = 10;

    protected const DEFAULT_LENGTH = 8;

    protected PromotionCodesRepositoryInterface $repository;

    protected CodeGeneratorInstructionInterface $instruction;

    public function __construct(?PromotionCodesRepositoryInterface $repository = null)
    {
        $this->repository = $repository ?? PromotionModels::promotionCodes();
        $this->instruction = CodeGeneratorInstruction::default();
    }

    /**
     * @throws CodeGenerationException
     */
    public static function oneFor(?CodeGeneratorInstructionInterface $instruction = null): string
    {
        return static::generate($instruction, 1)[0];
    }

    /**
     * @return string[]
     *
     * @throws CodeGenerationException
     */
    public static function manyFor(?CodeGeneratorInstructionInterface $instruction = null, int $count = 1): array
    {
        return static::generate($instruction, $count);
    }

    protected static function generate(?CodeGeneratorInstructionInterface $instruction = null, int $count = 1): array
    {
        $self = new self();
        if (null !== $instruction) {
            $self->setInstruction($instruction);
        }

        return $self->generateCodes($count);
    }

    public function setInstruction(CodeGeneratorInstructionInterface $instruction): void
    {
        $this->instruction = $instruction;
    }

    /**
     * @return string[]
     *
     * @throws CodeGenerationException when there are not enough free codes of the requested length
     */
    public function generateCodes(int $count): array
    {
        $codes = [];
        $failedRounds = 0;
        while (\count($codes) < $count) {
            $newCodes = array_diff_key(
                $this->eliminateExistingCodes($this->generateRawCodes($count - \count($codes) + 3)),
                $codes
            );

            $failedRounds = [] === $newCodes ? $failedRounds + 1 : 0;
            if ($failedRounds >= static::MAX_FAILED_ROUNDS) {
                throw CodeGenerationException::notEnoughCodes($this->codeLength());
            }

            $codes += $newCodes;
        }

        return \array_slice(array_values($codes), 0, $count);
    }

    /**
     * The database compares the codes without regard to case, so they are indexed in lower case.
     *
     * @param string[] $codes
     *
     * @return array<string, string>
     */
    protected function eliminateExistingCodes(array $codes): array
    {
        // The ORM saves numeric looking codes ('12345678', '8E878030') as numbers, which changes them.
        $codes = array_filter($codes, static fn (string $code): bool => !is_numeric($code));
        if ([] === $codes) {
            return [];
        }

        $existing = $this->indexByLowerCase($this->findExistingCodes(array_values($codes)));

        return array_diff_key($this->indexByLowerCase($codes), $existing);
    }

    /**
     * @param string[] $codes
     *
     * @return array<string, string>
     */
    protected function indexByLowerCase(array $codes): array
    {
        $indexed = [];
        foreach ($codes as $code) {
            $indexed[mb_strtolower((string) $code)] = (string) $code;
        }

        return $indexed;
    }

    /**
     * @param string[] $codes
     *
     * @return string[]
     */
    protected function findExistingCodes($codes)
    {
        return $this->repository->findByField('code', $codes)->pluck('code')->toArray();
    }

    /**
     * @return string[]
     */
    protected function generateRawCodes(int $count): array
    {
        $codes = [];
        for ($i = 0; $i < $count; ++$i) {
            $codes[] = $this->generateUniqueCode();
        }

        return $codes;
    }

    protected function generateUniqueCode(): string
    {
        $length = $this->codeLength();
        $hash = bin2hex(random_bytes(intdiv($length + 1, 2)));

        return $this->instruction->getPrefix()
            . strtoupper(substr($hash, 0, $length))
            . $this->instruction->getSuffix();
    }

    protected function codeLength(): int
    {
        return max(1, $this->instruction->getCodeLength() ?? static::DEFAULT_LENGTH);
    }
}
