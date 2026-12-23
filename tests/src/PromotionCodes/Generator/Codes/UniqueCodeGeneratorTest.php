<?php

declare(strict_types=1);

namespace Marktic\Promotion\Tests\PromotionCodes\Generator\Codes;

use Marktic\Promotion\PromotionCodes\Exceptions\CodeGenerationException;
use Marktic\Promotion\PromotionCodes\Generator\Codes\UniqueCodeGenerator;
use Marktic\Promotion\PromotionCodes\Generator\Instruction\CodeGeneratorInstruction;
use PHPUnit\Framework\TestCase;

class UniqueCodeGeneratorTest extends TestCase
{
    public function testGenerateMany()
    {
        $generator = \Mockery::mock(UniqueCodeGenerator::class)->makePartial();
        $generator->shouldAllowMockingProtectedMethods();
        $generator->shouldReceive('findExistingCodes')->andReturn(['existing']);

        $instruction = CodeGeneratorInstruction::default();
        $generator->setInstruction($instruction);

        $codes = $generator->generateCodes(10);
        static::assertCount(10, $codes);

        foreach ($codes as $code) {
            static::assertIsString($code);
            static::assertSame($instruction->getCodeLength(), \strlen($code));
        }
    }

    public function testGeneratWithExisting()
    {
        $generator = \Mockery::mock(UniqueCodeGenerator::class)->makePartial();
        $generator->shouldAllowMockingProtectedMethods();
        $generator->shouldReceive('findExistingCodes')->andReturn(['A1', 'A2', 'A5', 'A6'], []);
        $generator->shouldReceive('generateUniqueCode')
            ->andReturn('A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'A7', 'A8', 'A9', 'A10', 'A11');

        $instruction = CodeGeneratorInstruction::default();
        $generator->setInstruction($instruction);

        $codes = $generator->generateCodes(4);
        static::assertCount(4, $codes);

        self::assertSame(['A3', 'A4', 'A7', 'A8'], $codes);
    }

    public function testNumericCodesAreSkipped()
    {
        $generator = $this->createGenerator(['12345678', '8E878030', '0', 'ABCDEF12']);

        self::assertSame(['ABCDEF12'], $generator->generateCodes(1));
    }

    public function testCodesAreUniqueWithoutRegardToCase()
    {
        $generator = $this->createGenerator(['a1b', 'A1B', 'taken', 'B2C', 'C3D'], ['TAKEN']);

        self::assertCount(3, array_unique(array_map('strtolower', $generator->generateCodes(3))));
    }

    public function testStopsWhenThereAreNoFreeCodes()
    {
        $generator = $this->createGenerator(['A'], ['A']);

        $this->expectException(CodeGenerationException::class);
        $generator->generateCodes(5);
    }

    public function testLongCodes()
    {
        $generator = \Mockery::mock(UniqueCodeGenerator::class)->makePartial();
        $generator->shouldAllowMockingProtectedMethods();
        $generator->shouldReceive('findExistingCodes')->andReturn([]);

        $instruction = CodeGeneratorInstruction::default();
        $instruction->setCodeLength(64);
        $generator->setInstruction($instruction);

        self::assertSame(64, \strlen($generator->generateCodes(1)[0]));
    }

    /**
     * The last raw code is repeated for ever.
     */
    protected function createGenerator(array $rawCodes, array $existing = []): UniqueCodeGenerator
    {
        $generator = \Mockery::mock(UniqueCodeGenerator::class)->makePartial();
        $generator->shouldAllowMockingProtectedMethods();
        $generator->shouldReceive('findExistingCodes')->andReturn($existing);
        $generator->shouldReceive('generateUniqueCode')->andReturn(...$rawCodes);
        $generator->setInstruction(CodeGeneratorInstruction::default());

        return $generator;
    }
}
