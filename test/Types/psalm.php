<?php
/*
 * The cases of generators.php, as inferred by Psalm.
 *
 * This file is analysed by Psalm (composer psalm) but never executed:
 * each @psalm-check-type-exact fails the analysis when Psalm infers another type.
 * Expected types differ from the PHPStan ones where Psalm keeps literal types,
 * or merges integer ranges.
 */
namespace Eris\Types;

use Eris\Generator;
use Eris\Generators;
use Eris\Random\RandomRange;
use Eris\Random\RandSource;
use Eris\Sample;
use PHPUnit\Framework\Assert;

// Scalars
$actual = Generator\int();
/** @psalm-check-type-exact $actual = \Eris\Generator\IntegerGenerator<int> */;
$actual = Generator\pos();
/** @psalm-check-type-exact $actual = \Eris\Generator\IntegerGenerator<int<1, max>> */;
$actual = Generator\nat();
/** @psalm-check-type-exact $actual = \Eris\Generator\IntegerGenerator<int<0, max>> */;
$actual = Generator\neg();
/** @psalm-check-type-exact $actual = \Eris\Generator\IntegerGenerator<int<min, -1>> */;
$actual = Generator\choose(0, 9);
/** @psalm-check-type-exact $actual = \Eris\Generator\ChooseGenerator */;
$actual = Generator\byte();
/** @psalm-check-type-exact $actual = \Eris\Generator\ChooseGenerator */;
$actual = Generator\float();
/** @psalm-check-type-exact $actual = \Eris\Generator\FloatGenerator */;
$actual = Generator\bool();
/** @psalm-check-type-exact $actual = \Eris\Generator\BooleanGenerator */;
$actual = Generator\string();
/** @psalm-check-type-exact $actual = \Eris\Generator\StringGenerator */;
$actual = Generator\char();
/** @psalm-check-type-exact $actual = \Eris\Generator\CharacterGenerator */;
$actual = Generator\names();
/** @psalm-check-type-exact $actual = \Eris\Generator\NamesGenerator */;
$actual = Generator\regex('[a-z]{3}');
/** @psalm-check-type-exact $actual = \Eris\Generator\RegexGenerator */;
$actual = Generator\date();
/** @psalm-check-type-exact $actual = \Eris\Generator\DateGenerator */;
$actual = Generator\constant(2);
/** @psalm-check-type-exact $actual = \Eris\Generator\ConstantGenerator<2> */;

// elements() takes either one array of elements or several elements
$actual = Generator\elements(1, 2, 3);
/** @psalm-check-type-exact $actual = \Eris\Generator\ElementsGenerator<1|2|3> */;
$actual = Generator\elements([1, 2, 3]);
/** @psalm-check-type-exact $actual = \Eris\Generator\ElementsGenerator<1|2|3> */;
$actual = Generator\elements('A', 'B', 'C');
/** @psalm-check-type-exact $actual = \Eris\Generator\ElementsGenerator<'A'|'B'|'C'> */;
$actual = Generator\elements([1, 2], [3, 4]);
/** @psalm-check-type-exact $actual = \Eris\Generator\ElementsGenerator<list{1, 2}|list{3, 4}> */;
$actual = Generator\elements(10, 'hello-world', [1, 2]);
/** @psalm-check-type-exact $actual = \Eris\Generator\ElementsGenerator<'hello-world'|10|list{1, 2}> */;

// Collections
$actual = Generator\seq(Generator\int());
/** @psalm-check-type-exact $actual = \Eris\Generator\SequenceGenerator<int> */;
$actual = Generator\vector(3, Generator\nat());
/** @psalm-check-type-exact $actual = \Eris\Generator\VectorGenerator<int<0, max>> */;
$actual = Generator\set(Generator\nat());
/** @psalm-check-type-exact $actual = \Eris\Generator\SetGenerator<int<0, max>> */;
$actual = Generator\subset(['a', 'b', 'c']);
/** @psalm-check-type-exact $actual = \Eris\Generator\SubsetGenerator<'a'|'b'|'c'> */;
$actual = Generator\tuple(Generator\int(), Generator\string());
/** @psalm-check-type-exact $actual = \Eris\Generator\TupleGenerator<int|string> */;
$actual = Generator\tuple([Generator\int(), Generator\string()]);
/** @psalm-check-type-exact $actual = \Eris\Generator\TupleGenerator<int|string> */;
$actual = Generator\associative([
    'letter' => Generator\elements('A', 'B', 'C'),
    'cipher' => Generator\choose(0, 9),
]);
/** @psalm-check-type-exact $actual = \Eris\Generator\AssociativeArrayGenerator<'cipher'|'letter', 'A'|'B'|'C'|int> */;

// Composites
$actual = Generator\oneOf(Generator\pos(), Generator\neg(), Generator\float());
/** @psalm-check-type-exact $actual = \Eris\Generator\OneOfGenerator<float|int> */;
$actual = Generator\frequency([8, Generator\choose(1, 100)], [4, Generator\choose(100, 200)]);
/** @psalm-check-type-exact $actual = \Eris\Generator\FrequencyGenerator<int> */;
$actual = Generator\frequency([8, false], [4, 0], [4, '']);
/** @psalm-check-type-exact $actual = \Eris\Generator\FrequencyGenerator<''|0|false> */;
$actual = Generator\map(function (int $n): \DateTimeImmutable {
    return new \DateTimeImmutable('@' . $n);
}, Generator\nat());
/** @psalm-check-type-exact $actual = \Eris\Generator\MapGenerator<int<0, max>, \DateTimeImmutable> */;
$actual = Generator\bind(Generator\nat(), function (int $n) {
    return Generator\vector($n, Generator\string());
});
/** @psalm-check-type-exact $actual = \Eris\Generator\BindGenerator<int<0, max>, list<string>> */;
$actual = Generator\suchThat(function (int $n): bool {
    return $n > 42;
}, Generator\int());
/** @psalm-check-type-exact $actual = \Eris\Generator\SuchThatGenerator<int> */;
// Known limitation: Psalm sees a Constraint as a callable (it has __invoke())
// and reports the argument, although the inferred type is right.
/** @psalm-suppress InvalidArgument */
$actual = Generator\filter(Assert::greaterThan(0), Generator\int());
/** @psalm-check-type-exact $actual = \Eris\Generator\SuchThatGenerator<int> */;

// The static methods of Generators are annotated like the functions
$actual = Generators::nat();
/** @psalm-check-type-exact $actual = \Eris\Generator\IntegerGenerator<int<0, max>> */;
$actual = Generators::elements([1, 2, 3]);
/** @psalm-check-type-exact $actual = \Eris\Generator\ElementsGenerator<1|2|3> */;
$actual = Generators::seq(Generators::int());
/** @psalm-check-type-exact $actual = \Eris\Generator\SequenceGenerator<int> */;
$actual = Generators::tuple(Generators::int(), Generators::string());
/** @psalm-check-type-exact $actual = \Eris\Generator\TupleGenerator<int|string> */;
$actual = Generators::oneOf(Generators::pos(), Generators::neg());
// Not exact: Psalm merges the two ranges into int<min, max>, which it cannot
// compare exactly with the int that it reads in a docblock.
/** @psalm-check-type $actual = \Eris\Generator\OneOfGenerator<int> */;

// Generated values
$rand = new RandomRange(new RandSource());
$actual = Generators::nat()(10, $rand)->unbox();
/** @psalm-check-type-exact $actual = int<0, max> */;
$actual = Generators::seq(Generators::int())(10, $rand)->unbox();
/** @psalm-check-type-exact $actual = list<int> */;
$actual = Sample::of(Generators::nat(), $rand)->repeat(10)->collected();
/** @psalm-check-type-exact $actual = list<int<0, max>> */;
