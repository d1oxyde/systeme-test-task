<?php

declare(strict_types=1);

namespace App\Tests\Support;

use Codeception\Actor;
use Codeception\Util\HttpCode;

use function json_decode;

/**
 * Inherited Methods
 *
 * @method void wantTo($text)
 * @method void wantToTest($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause($vars = [])
 *
 * @SuppressWarnings(PHPMD)
*/
class FunctionalTester extends Actor
{
    use _generated\FunctionalTesterActions;

    /**
     * Define custom actions here
     */
    public function assertJsonResponse(array $expected): void
    {
        $json = $this->grabResponse();
        $this->assertJson($json);

        $data = json_decode($json, true);
        if (isset($data['debug'])) {
            unset($data['debug']);
        }

        $this->assertEquals($expected, $data);
    }

    public function assertJsonSuccessResponse(mixed $expectedData): void
    {
        $this->assertJsonResponse(['data' => $expectedData]);
    }

    public function assertJsonErrorResponse(string $expectedCode, string $expectedMessage): void
    {
        $this->assertJsonResponse([
            'error' => [
                'code' => $expectedCode,
                'message' => $expectedMessage,
            ],
        ]);
    }

    public function assertJsonValidationErrorResponse(array $expectedViolations): void
    {
        $this->seeResponseCodeIs(HttpCode::UNPROCESSABLE_ENTITY);
        $this->assertJsonResponse([
            'error' => [
                'code' => 'INVALID_INPUT_DATA',
                'message' => 'Data validation failed',
                'violations' => $expectedViolations,
            ],
        ]);
    }
}
