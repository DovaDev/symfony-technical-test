<?php

namespace App\Tests\Entity;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserTest extends KernelTestCase
{
    private ?ValidatorInterface $validator;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->validator = self::getContainer()->get('validator');
    }

    public function testValidUser(): void
    {
        $user = new User();
        $user->setName('Juan Pérez');
        $user->setAge(30);

        $errors = $this->validator->validate($user);

        $this->assertCount(0, $errors);
        $this->assertEquals('Juan Pérez', $user->getName());
        $this->assertEquals(30, $user->getAge());
        $this->assertNotNull($user->getCreatedAt());
    }

    public function testInvalidShortName(): void
    {

        $user = new User();
        $user->setName('Jo');
        $user->setAge(30);

        $errors = $this->validator->validate($user);

        $this->assertGreaterThan(0, count($errors));

        $hasNameError = false;
        foreach ($errors as $error) {
            if ($error->getPropertyPath() === 'name') {
                $hasNameError = true;
                $this->assertStringContainsString('3 caracteres', $error->getMessage());
            }
        }

        $this->assertTrue($hasNameError);
    }

    public function testInvalidAge(): void
    {
        $user = new User();
        $user->setName('Juan Pérez');
        $user->setAge(5);

        $errors = $this->validator->validate($user);
        
        $this->assertGreaterThan(0, count($errors));
        
        $hasAgeError = false;
        foreach ($errors as $error) {
            if ($error->getPropertyPath() === 'age') {
                $hasAgeError = true;
                $this->assertStringContainsString('mayor a 5', $error->getMessage());
            }
        }
        
        $this->assertTrue($hasAgeError);
    }
}
