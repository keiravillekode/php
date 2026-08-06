<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

/**
 * JSON doesn't allow hexadecimal literals.
 * All numbers are given as decimal literals instead.
 * An error should be expected for incomplete sequences.
 * It is highly recommended that your track's test generator display all numbers as hexadecimal literals.
 */
final class VariableLengthQuantityTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once('VariableLengthQuantity.php');
    }
    /** uuid: 35c9db2e-f781-4c52-b73b-8e76427defd0 */
    #[\PHPUnit\Framework\Attributes\TestDox('Zero')]
    public function testZero(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: be44d299-a151-4604-a10e-d4b867f41540 */
    #[\PHPUnit\Framework\Attributes\TestDox('Arbitrary single byte')]
    public function testArbitrarySingleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 890bc344-cb80-45af-b316-6806a6971e81 */
    #[\PHPUnit\Framework\Attributes\TestDox('Asymmetric single byte')]
    public function testAsymmetricSingleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: ea399615-d274-4af6-bbef-a1c23c9e1346 */
    #[\PHPUnit\Framework\Attributes\TestDox('Largest single byte')]
    public function testLargestSingleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 77b07086-bd3f-4882-8476-8dcafee79b1c */
    #[\PHPUnit\Framework\Attributes\TestDox('Smallest double byte')]
    public function testSmallestDoubleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 63955a49-2690-4e22-a556-0040648d6b2d */
    #[\PHPUnit\Framework\Attributes\TestDox('Arbitrary double byte')]
    public function testArbitraryDoubleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 4977d113-251b-4d10-a3ad-2f5a7756bb58 */
    #[\PHPUnit\Framework\Attributes\TestDox('Asymmetric double byte')]
    public function testAsymmetricDoubleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 29da7031-0067-43d3-83a7-4f14b29ed97a */
    #[\PHPUnit\Framework\Attributes\TestDox('Largest double byte')]
    public function testLargestDoubleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 3345d2e3-79a9-4999-869e-d4856e3a8e01 */
    #[\PHPUnit\Framework\Attributes\TestDox('Smallest triple byte')]
    public function testSmallestTripleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 5df0bc2d-2a57-4300-a653-a75ee4bd0bee */
    #[\PHPUnit\Framework\Attributes\TestDox('Arbitrary triple byte')]
    public function testArbitraryTripleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 6731045f-1e00-4192-b5ae-98b22e17e9f7 */
    #[\PHPUnit\Framework\Attributes\TestDox('Asymmetric triple byte')]
    public function testAsymmetricTripleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: f51d8539-312d-4db1-945c-250222c6aa22 */
    #[\PHPUnit\Framework\Attributes\TestDox('Largest triple byte')]
    public function testLargestTripleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: da78228b-544f-47b7-8bfe-d16b35bbe570 */
    #[\PHPUnit\Framework\Attributes\TestDox('Smallest quadruple byte')]
    public function testSmallestQuadrupleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 11ed3469-a933-46f1-996f-2231e05d7bb6 */
    #[\PHPUnit\Framework\Attributes\TestDox('Arbitrary quadruple byte')]
    public function testArbitraryQuadrupleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: b45ef770-cbba-48c2-bd3c-c6362679516e */
    #[\PHPUnit\Framework\Attributes\TestDox('Asymmetric quadruple byte')]
    public function testAsymmetricQuadrupleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: d5f3f3c3-e0f1-4e7f-aad0-18a44f223d1c */
    #[\PHPUnit\Framework\Attributes\TestDox('Largest quadruple byte')]
    public function testLargestQuadrupleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 91a18b33-24e7-4bfb-bbca-eca78ff4fc47 */
    #[\PHPUnit\Framework\Attributes\TestDox('Smallest quintuple byte')]
    public function testSmallestQuintupleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 5f34ff12-2952-4669-95fe-2d11b693d331 */
    #[\PHPUnit\Framework\Attributes\TestDox('Arbitrary quintuple byte')]
    public function testArbitraryQuintupleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 9be46731-7cd5-415c-b960-48061cbc1154 */
    #[\PHPUnit\Framework\Attributes\TestDox('Asymmetric quintuple byte')]
    public function testAsymmetricQuintupleByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 7489694b-88c3-4078-9864-6fe802411009 */
    #[\PHPUnit\Framework\Attributes\TestDox('Maximum 32-bit integer input')]
    public function testMaximum32BitIntegerInput(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: f9b91821-cada-4a73-9421-3c81d6ff3661 */
    #[\PHPUnit\Framework\Attributes\TestDox('Two single-byte values')]
    public function testTwoSingleByteValues(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 68694449-25d2-4974-ba75-fa7bb36db212 */
    #[\PHPUnit\Framework\Attributes\TestDox('Two multi-byte values')]
    public function testTwoMultiByteValues(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 51a06b5c-de1b-4487-9a50-9db1b8930d85 */
    #[\PHPUnit\Framework\Attributes\TestDox('Many multi-byte values')]
    public function testManyMultiByteValues(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: baa73993-4514-4915-bac0-f7f585e0e59a */
    #[\PHPUnit\Framework\Attributes\TestDox('One byte')]
    public function testOneByte(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 72e94369-29f9-46f2-8c95-6c5b7a595aee */
    #[\PHPUnit\Framework\Attributes\TestDox('Two bytes')]
    public function testTwoBytes(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: df5a44c4-56f7-464e-a997-1db5f63ce691 */
    #[\PHPUnit\Framework\Attributes\TestDox('Three bytes')]
    public function testThreeBytes(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: 1bb58684-f2dc-450a-8406-1f3452aa1947 */
    #[\PHPUnit\Framework\Attributes\TestDox('Four bytes')]
    public function testFourBytes(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: cecd5233-49f1-4dd1-a41a-9840a40f09cd */
    #[\PHPUnit\Framework\Attributes\TestDox('Maximum 32-bit integer')]
    public function testMaximum32BitInteger(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: e7d74ba3-8b8e-4bcb-858d-d08302e15695 */
    #[\PHPUnit\Framework\Attributes\TestDox('Incomplete sequence causes error')]
    public function testIncompleteSequenceCausesError(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: aa378291-9043-4724-bc53-aca1b4a3fcb6 */
    #[\PHPUnit\Framework\Attributes\TestDox('Incomplete sequence causes error, even if value is zero')]
    public function testIncompleteSequenceCausesErrorEvenIfValueIsZero(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
    /** uuid: a91e6f5a-c64a-48e3-8a75-ce1a81e0ebee */
    #[\PHPUnit\Framework\Attributes\TestDox('Multiple values')]
    public function testMultipleValues(): void
    {
        $this->markTestIncomplete('This test has not been implemented yet.');
    }
}
