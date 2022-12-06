<?php

namespace Tests\Unit\Factories;

use Xint0\WialonPhp\Factories\RequestFactory;
use Tests\TestCase;

/** @covers \Xint0\WialonPhp\Factories\RequestFactory */
class RequestFactoryTest extends TestCase
{
    public function test_can_create_instance_without_base_uri(): void
    {
        $sut = new RequestFactory();
        $this->assertInstanceOf(RequestFactory::class, $sut);
    }

    public function test_new_instance_has_expected_default_base_uri(): void
    {
        $expected = 'https://hst-api.wialon.com/wialon/ajax.html';
        $sut = new RequestFactory();
        $this->assertSame($expected, (string)$sut->baseUri());
    }

    public function test_new_instance_has_expected_custom_base_uri(): void
    {
        $expected = 'https://track.agilogistics.net';
        $sut = new RequestFactory($expected);
        $this->assertSame($expected, (string)$sut->baseUri());
    }

    public function test_make_login_request_returns_request_interface_with_post_http_method(): void
    {
        $token = 'test_token';
        $sut = new RequestFactory();
        $actual = $sut->makeLoginRequest($token);
        $this->assertSame('POST', $actual->getMethod());
    }

    public function test_make_login_request_returns_request_interface_with_expected_headers(): void
    {
        $token = 'test_token';
        $expected = [
            'Host' => ['hst-api.wialon.com'],
            'Accept' => ['application/json'],
            'Content-Type' => ['application/x-www-form-urlencoded'],
        ];
        $sut = new RequestFactory();
        $actual = $sut->makeLoginRequest($token);

        $this->assertSame($expected, $actual->getHeaders());
    }

    public function test_make_login_request_returns_request_interface_with_expected_body(): void
    {
        $token = 'test_token';
        $expected = 'svc=' . urlencode('token/login') . '&params=' . urlencode(json_encode(compact('token')));
        $sut = new RequestFactory();
        $actual = $sut->makeLoginRequest($token);

        $this->assertSame($expected, (string)$actual->getBody());
    }

    public function test_make_logout_request_returns_request_interface_with_expected_headers(): void
    {
        $session_id = 'test_session_id';
        $expected = [
            'Host' => ['hst-api.wialon.com'],
            'Accept' => ['application/json'],
            'Content-Type' => ['application/x-www-form-urlencoded'],
        ];
        $sut = new RequestFactory();
        $actual = $sut->makeLogoutRequest($session_id);

        $this->assertSame($expected, $actual->getHeaders());
    }

    public function test_make_logout_request_returns_request_interface_with_expected_body(): void
    {
        $session_id = 'test_session_id';
        $expected = 'svc=' . urlencode('core/logout') . '&params=' . urlencode('{}') . '&sid=' . urlencode($session_id);
        $sut = new RequestFactory();
        $actual = $sut->makeLogoutRequest($session_id);

        $this->assertSame($expected, (string)$actual->getBody());
    }

    public function test_make_search_items_request_returns_request_interface_with_expected_headers(): void
    {
        $session_id = 'test_session_id';
        $params = [
            'spec' => [
                'itemsType' => 'avl_unit',
                'propName' => 'sys_name',
                'propValueMask' => 'test',
                'sortType' => '',
                'propType' => '',
            ],
            'force' => 1,
            'flags' => 0x411,
            'from' => 0,
            'to' => 0,
            'or_logic' => false,
        ];

        $expected = [
            'Host' => ['hst-api.wialon.com'],
            'Accept' => ['application/json'],
            'Content-Type' => ['application/x-www-form-urlencoded'],
        ];
        $sut = new RequestFactory();
        $actual = $sut->makeSearchItemsRequest($params, $session_id);

        $this->assertSame($expected, $actual->getHeaders());
    }

    public function test_make_search_items_request_returns_request_interface_with_expected_body(): void
    {
        $session_id = 'test_session_id';
        $params = [
            'spec' => [
                'itemsType' => 'avl_unit',
                'propName' => 'sys_name',
                'propValueMask' => 'test',
                'sortType' => '',
                'propType' => '',
            ],
            'force' => 1,
            'flags' => 0x411,
            'from' => 0,
            'to' => 0,
            'or_logic' => false,
        ];
        $expected = 'svc=' . urlencode('core/search_items') .
            '&params=' . urlencode(json_encode($params)) .
            '&sid=' . urlencode($session_id);
        $sut = new RequestFactory();

        $actual = $sut->makeSearchItemsRequest($params, $session_id);
        $this->assertSame($expected, (string)$actual->getBody());
    }
}
