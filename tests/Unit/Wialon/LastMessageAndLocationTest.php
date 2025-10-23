<?php

/**
 * xint0/wialon-php
 *
 * Cliente API de Wialon.
 *
 * @author Rogelio Jacinto
 * @copyright 2023 Rogelio Jacinto
 * @license https://gitlab.com/xint0-open-source/wialon-php/-/blob/main/LICENSE MIT License
 */

namespace Tests\Unit\Wialon;

use Exception;
use GuzzleHttp\Psr7\Utils;
use Http\Message\RequestMatcher\RequestMatcher;
use Http\Mock\Client;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Tests\TestCase;
use Jhamnerx\WialonApiPhp\Factories\RequestFactory;
use Jhamnerx\WialonApiPhp\Wialon;
use Jhamnerx\WialonApiPhp\WialonException;

#[CoversClass(Wialon::class)]
#[UsesClass(RequestFactory::class)]
#[UsesClass(WialonException::class)]
class LastMessageAndLocationTest extends TestCase
{
    public function test_makes_expected_request(): void
    {
        $baseUri = 'https://hosting.wialon.us';
        $token = '156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107';
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');
        $loginResponseBody = $this->getFixtureContents('login_response.json');
        $session_id = json_decode($loginResponseBody, true)['eid'];

        $mockClient->on($requestMatcher, function (RequestInterface $request) use ($loginResponseBody) {
            $requestBody = (string)$request->getBody();

            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('core/search_items'))) {
                $searchItemsResponse = json_encode([
                    'items' => [
                        [
                            'id' => 123,
                            'nm' => 'Test Unit',
                            'cls' => 'avl_unit',
                            'pos' => [
                                'y' => 53.84541,
                                'x' => 27.4470783333,
                                'z' => 0,
                                's' => 25,
                                'c' => 285,
                                'sc' => 255
                            ],
                            'sns' => [
                                [
                                    'id' => 1,
                                    'n' => 'Sensor 1',
                                    't' => 'fuel'
                                ]
                            ],
                            'cneh' => [
                                [
                                    'id' => 1,
                                    'n' => 'Counter 1'
                                ]
                            ],
                            'lmsg' => [
                                't' => 1426233861,
                                'f' => 7,
                                'tp' => 'ud',
                                'pos' => [
                                    'y' => 53.84541,
                                    'x' => 27.4470783333,
                                    'z' => 0,
                                    's' => 25,
                                    'c' => 285,
                                    'sc' => 255
                                ]
                            ]
                        ]
                    ],
                    'searchSpec' => [
                        'itemsType' => 'avl_unit',
                        'propName' => 'sys_name',
                        'propValueMask' => 'Test Unit',
                        'sortType' => 'sys_name'
                    ],
                    'dataFlags' => 13313,
                    'totalItemsCount' => 1
                ]);
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($searchItemsResponse));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon($baseUri, $mockClient);
        $sut->login($token);

        $sut->lastMessageAndLocation('Test Unit');

        $requests = $mockClient->getRequests();
        $this->assertCount(2, $requests); // login, search_items

        // Verificar request de search_items
        $searchItemsRequest = $requests[1];
        $expectedSearchBody = 'svc=' . urlencode('core/search_items') .
            '&params=' . urlencode(json_encode([
                'spec' => [
                    'itemsType' => 'avl_unit',
                    'propName' => 'sys_name',
                    'propValueMask' => 'Test Unit',
                    'sortType' => 'sys_name'
                ],
                'force' => 1,
                'flags' => 13313, // 1024 + 4096 + 8192 + 1
                'from' => 0,
                'to' => 0
            ])) .
            '&sid=' . urlencode($session_id);
        $this->assertSame($expectedSearchBody, (string)$searchItemsRequest->getBody());
    }

    public function test_returns_expected_value_on_success(): void
    {
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');

        $mockClient->on($requestMatcher, function (RequestInterface $request) {
            $requestBody = (string)$request->getBody();

            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $loginResponseBody = $this->getFixtureContents('login_response.json');
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('core/search_items'))) {
                $searchItemsResponse = [
                    'items' => [
                        [
                            'id' => 123,
                            'nm' => 'Test Unit',
                            'cls' => 'avl_unit',
                            'pos' => [
                                'y' => 53.84541,
                                'x' => 27.4470783333,
                                'z' => 0,
                                's' => 25,
                                'c' => 285,
                                'sc' => 255
                            ],
                            'sns' => [
                                [
                                    'id' => 1,
                                    'n' => 'Sensor 1',
                                    't' => 'fuel'
                                ]
                            ],
                            'cneh' => [
                                [
                                    'id' => 1,
                                    'n' => 'Counter 1'
                                ]
                            ],
                            'lmsg' => [
                                't' => 1426233861,
                                'f' => 7,
                                'tp' => 'ud',
                                'pos' => [
                                    'y' => 53.84541,
                                    'x' => 27.4470783333,
                                    'z' => 0,
                                    's' => 25,
                                    'c' => 285,
                                    'sc' => 255
                                ]
                            ]
                        ]
                    ],
                    'searchSpec' => [
                        'itemsType' => 'avl_unit',
                        'propName' => 'sys_name',
                        'propValueMask' => 'Test Unit',
                        'sortType' => 'sys_name'
                    ],
                    'dataFlags' => 13313,
                    'totalItemsCount' => 1
                ];
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor(json_encode($searchItemsResponse)));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon('https://hosting.wialon.us', $mockClient);
        $sut->login('156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107');

        $actual = $sut->lastMessageAndLocation('Test Unit');

        $expected = [
            'unit' => [
                'id' => 123,
                'nm' => 'Test Unit',
                'cls' => 'avl_unit',
                'pos' => [
                    'y' => 53.84541,
                    'x' => 27.4470783333,
                    'z' => 0,
                    's' => 25,
                    'c' => 285,
                    'sc' => 255
                ],
                'sns' => [
                    [
                        'id' => 1,
                        'n' => 'Sensor 1',
                        't' => 'fuel'
                    ]
                ],
                'cneh' => [
                    [
                        'id' => 1,
                        'n' => 'Counter 1'
                    ]
                ],
                'lmsg' => [
                    't' => 1426233861,
                    'f' => 7,
                    'tp' => 'ud',
                    'pos' => [
                        'y' => 53.84541,
                        'x' => 27.4470783333,
                        'z' => 0,
                        's' => 25,
                        'c' => 285,
                        'sc' => 255
                    ]
                ]
            ],
            'location' => [
                'lat' => 53.84541,
                'lng' => 27.4470783333,
                'speed' => 25,
                'course' => 285
            ],
            'sensors' => [
                [
                    'id' => 1,
                    'n' => 'Sensor 1',
                    't' => 'fuel'
                ]
            ],
            'counters' => [
                [
                    'id' => 1,
                    'n' => 'Counter 1'
                ]
            ],
            'last_message' => [
                't' => 1426233861,
                'f' => 7,
                'tp' => 'ud',
                'pos' => [
                    'y' => 53.84541,
                    'x' => 27.4470783333,
                    'z' => 0,
                    's' => 25,
                    'c' => 285,
                    'sc' => 255
                ]
            ]
        ];

        $this->assertSame($expected, $actual);
    }

    public function test_returns_null_when_no_unit_found(): void
    {
        $mockClient = new Client();
        $mockClient->setDefaultException(new Exception('Unexpected request'));
        $requestMatcher = new RequestMatcher('wialon/ajax.html', 'hosting.wialon.us', 'POST', 'https');

        $mockClient->on($requestMatcher, function (RequestInterface $request) {
            $requestBody = (string)$request->getBody();

            if (str_contains($requestBody, 'svc=' . urlencode('token/login'))) {
                $loginResponseBody = $this->getFixtureContents('login_response.json');
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor($loginResponseBody));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            if (str_contains($requestBody, 'svc=' . urlencode('core/search_items'))) {
                $searchItemsResponse = [
                    'items' => [],
                    'searchSpec' => [
                        'itemsType' => 'avl_unit',
                        'propName' => 'sys_name',
                        'propValueMask' => 'Nonexistent Unit',
                        'sortType' => 'sys_name'
                    ],
                    'dataFlags' => 13313,
                    'totalItemsCount' => 0
                ];
                $stubResponse = $this->createStub(ResponseInterface::class);
                $stubResponse->method('getBody')->willReturn(Utils::streamFor(json_encode($searchItemsResponse)));
                $stubResponse->method('getStatusCode')->willReturn(200);
                return $stubResponse;
            }

            throw new Exception('Unexpected request');
        });

        $sut = new Wialon('https://hosting.wialon.us', $mockClient);
        $sut->login('156a18f01873adf2d8c01325554796bf985FCAB31204FD8DC5D33C2A5F1A985329CD6107');

        $actual = $sut->lastMessageAndLocation('Nonexistent Unit');

        $this->assertNull($actual);
    }
}
