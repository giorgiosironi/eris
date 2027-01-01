<?php
namespace Eris;

class FacadeTest extends \PHPUnit\Framework\TestCase
{
    public function testCanReplayGeneratedValuesOutsidePHPUnit(): void
    {
        $previous = getenv('ERIS_SEED');
        try {
            putenv('ERIS_SEED');
            $first = new Facade();
            $values = $this->generateIntegers($first);

            putenv('ERIS_SEED=' . $first->getSeed());
            $replay = new Facade();
            $this->assertSame($first->getSeed(), $replay->getSeed());
            $this->assertSame($values, $this->generateIntegers($replay));
        } finally {
            putenv($previous === false ? 'ERIS_SEED' : 'ERIS_SEED=' . $previous);
        }
    }

    private function generateIntegers(Facade $facade): array
    {
        $values = [];
        $facade->forAll(Generators::int())->then(function ($integer) use (&$values) {
            $values[] = $integer;
        });
        $this->assertNotEmpty($values);
        return $values;
    }
}
