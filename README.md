<p align="center">
    <a href="https://github.com/yiisoft" target="_blank">
        <img alt="Yii Framework" src="https://avatars0.githubusercontent.com/u/993323" height="100px">
    </a>
    <h1 align="center">Yii2 Web Extension</h1>
</p>

[Yii2](https://github.com/yiisoft/yii2) extension for web applications: typed **GET** and **POST** parameters in `Request`, a cookie manager, and `Html` helpers, including ones for Bootstrap 3, 4 and 5.

[![PHP](https://img.shields.io/badge/%3E%3D7.4-7A86B8.svg?style=for-the-badge&logo=php&logoColor=white&label=PHP)](https://www.php.net/releases/7_4_0.php)
[![Yii 2.0.x](https://img.shields.io/badge/%3E%3D2.0.53-247BA0.svg?style=for-the-badge&logo=yii&logoColor=white&label=Yii)](https://github.com/yiisoft/yii2/tree/2.0.53)
[![Total Downloads](https://img.shields.io/packagist/dt/mspirkov/yii2-web.svg?style=for-the-badge&logo=composer&logoColor=white&label=Downloads)](https://packagist.org/packages/mspirkov/yii2-web)
[![Tests](https://img.shields.io/github/actions/workflow/status/mspirkov/yii2-web/tests.yml?branch=main&style=for-the-badge&logo=github&label=Tests)](https://github.com/mspirkov/yii2-web/actions/workflows/tests.yml)
[![Coverage](https://img.shields.io/codecov/c/github/mspirkov/yii2-web.svg?branch=main&style=for-the-badge&logo=codecov&logoColor=white&label=Coverage)](https://codecov.io/github/mspirkov/yii2-web)
[![PHPStan Level Max](https://img.shields.io/badge/Max-7A86B8.svg?style=for-the-badge&label=PHPStan%20Level)](https://github.com/mspirkov/yii2-web/blob/main/phpstan.dist.neon)

## Support

If you like this project, give it a ⭐ on [GitHub](https://github.com/mspirkov/yii2-web) — it helps others
discover it.

## Installation

Run

```bash
php composer.phar require mspirkov/yii2-web
```

or add

```json
"mspirkov/yii2-web": "^1.0"
```

to the `require` section of your `composer.json` file.

## Components

- [CookieManager](#cookiemanager)
- [Html](#html)
- [HtmlTrait](#htmltrait)
- [Request](#request)
- [RequestTrait](#requesttrait)

### CookieManager

A utility class for managing cookies.

This class encapsulates the logic for adding, removing, checking existence, and retrieving cookies, using the `\yii\web\Request`
and `\yii\web\Response` objects. It simplifies working with cookies by abstracting implementation details and providing more
convenient methods.

It contains the following methods:

- `has` - checks if a cookie with the specified name exists.
- `get` - returns the cookie with the specified name.
- `add` - adds a cookie to the response.
- `remove` - removes a cookie.
- `removeAll` - removes all cookies from the response. Cookies that are already stored in the browser are not deleted.

> [!WARNING]
>
> `has` and `get` can also read cookies directly from `$_COOKIE` (if `$inRequest` / `$fromRequest` is `false`).
> Such cookies are not validated even if `enableCookieValidation` of the `request` component is enabled, so their values
> may have been modified by the client.

#### Usage example

##### Initialization

Add the definition to the `container` configuration in the `definitions` section:

```php
use MSpirkov\Yii2\Web\CookieManagerInterface;
use MSpirkov\Yii2\Web\CookieManager;
use yii\di\Instance;
use yii\web\Request;
use yii\web\Response;

return [
    ...
    'container' => [
        'definitions' => [
            CookieManagerInterface::class => static fn() => new CookieManager(
                Instance::ensure('request', Request::class),
                Instance::ensure('response', Response::class),
            ),
        ],
    ],
    ...
];
```

##### Usage

```php
use MSpirkov\Yii2\Web\CookieManagerInterface;

final readonly class ExampleService
{
    public function __construct(
        private CookieManagerInterface $cookieManager,
    ) {}

    public function addCookie(): void
    {
        $this->cookieManager->add([
            'name' => 'someCookieName',
            'value' => 'someCookieValue',
        ]);
    }
}
```

### Html

This package contains 4 helpers:

1. `MSpirkov\Yii2\Web\Html` - a helper that extends `yii\helpers\Html`
2. `MSpirkov\Yii2\Web\Bootstrap3\Html` - a helper that extends `yii\bootstrap\Html`
3. `MSpirkov\Yii2\Web\Bootstrap4\Html` - a helper that extends `yii\bootstrap4\Html`
4. `MSpirkov\Yii2\Web\Bootstrap5\Html` - a helper that extends `yii\bootstrap5\Html`

> [!IMPORTANT]
>
> To use Bootstrap helpers, you need to install the corresponding packages ([yii2-bootstrap](https://github.com/yiisoft/yii2-bootstrap),
> [yii2-bootstrap4](https://github.com/yiisoft/yii2-bootstrap4),
> or [yii2-bootstrap5](https://github.com/yiisoft/yii2-bootstrap5))

All of them contain methods from the [HtmlTrait](#htmltrait) and allow you to use its features without
having to create your own basic helper.

### HtmlTrait

A trait that extends the basic functionality of the `\yii\helpers\Html` helper.

#### Usage example

```php
use MSpirkov\Yii2\Web\HtmlTrait;

final class Html extends \yii\helpers\Html
{
    use HtmlTrait;
}
```

You can also use this trait with other helpers that extends `\yii\helpers\Html`. For example:

```php
use MSpirkov\Yii2\Web\HtmlTrait;

final class Html extends \yii\bootstrap5\Html
{
    use HtmlTrait;
}
```

#### Method `singleButtonForm`

Creates a form as a single button with hidden inputs. This can be useful when you need to perform an action
when you click a button, such as deleting an item. This allows you to easily perform a request without
manually creating a form, hidden inputs, etc.

Usage example:

```php
<?= Html::singleButtonForm(['product/delete'], ['id' => $product->id], 'Delete'); ?>
```

### Request

A wrapper for `\yii\web\Request` that uses the capabilities of [RequestTrait](#requesttrait)
and allows you to use them without having to create your own basic `Request`.

#### Configuration

First, you need to replace the `request` component in the configuration:

```php
use MSpirkov\Yii2\Web\Request;

return [
    ...
    'components' => [
        'request' => [
            'class' => Request::class,
            ...
        ],
        ...
    ],
];
```

#### IDE Autocomplete (Optional)

You also need to specify this class in `__autocomplete.php` so that the IDE knows which class to use:

```php
<?php

use yii\BaseYii;
use yii\web\Application as BaseWebApplication;
use yii\console\Application as BaseConsoleApplication;
use MSpirkov\Yii2\Web\Request;

final class Yii extends BaseYii
{
    /** @var __WebApplication|__ConsoleApplication  */
    public static $app;
}

/**
 * @property-read Request $request
 */
final class __WebApplication extends BaseWebApplication {}

final class __ConsoleApplication extends BaseConsoleApplication {}
```

#### Basic Controller (Optional)

I also recommend that you create your own basic controller and specify `Request` there:

```php
use MSpirkov\Yii2\Web\Request;
use yii\di\Instance;
use yii\web\Controller as BaseController;

/**
 * @property Request $request
 */
abstract class AbstractController extends BaseController
{
    public function init(): void
    {
        parent::init();

        $this->request = Instance::ensure($this->request, Request::class);
    }
}
```

#### Usage example

```php
final class ProductController extends AbstractController
{
    public function __construct(
        string $id,
        Module $module,
        private readonly ProductService $service,
        array $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionDelete(): array
    {
        $this->response->format = Response::FORMAT_JSON;

        return $this->service->delete($this->request->getPostInt('id', required: true));
    }
}
```

### RequestTrait

A trait for easier handling of **GET** and **POST** parameters.

> [!IMPORTANT]
>
> All parameter retrieval methods also allow you to mark parameters as required using the `$required` parameter.
>
> The `*Int`, `*Float` and `*Bool` methods treat an empty string as a missing parameter: they return the default
> value, or throw an exception if the parameter is required.

It contains the following methods:

- `getGetInt` - gets the value of a **GET** parameter by its name and tries to convert it to an integer.
- `getGetFloat` - gets the value of the **GET** parameter by its name and tries to convert it to a floating-point number.
- `getGetBool` - gets the value of the **GET** parameter by its name and tries to convert it to a boolean.
- `getGetString` - gets the value of the **GET** parameter by its name and tries to convert it to a string.
- `getGetArray` - gets the value of the **GET** parameter by its name and tries to convert it to an array.
- `getPostInt` - gets the value of a **POST** parameter by its name and tries to convert it to an integer.
- `getPostFloat` - gets the value of the **POST** parameter by its name and tries to convert it to a floating-point number.
- `getPostBool` - gets the value of the **POST** parameter by its name and tries to convert it to a boolean.
- `getPostString` - gets the value of the **POST** parameter by its name and tries to convert it to a string.
- `getPostArray` - gets the value of the **POST** parameter by its name and checks that the value is an array.

> [!NOTE]
>
> `getGetArray` converts a scalar value to an array with a single element (for example, `?ids=5` gives `['5']`),
> while `getPostArray` throws an exception if the value is not an array.

#### Usage example

```php
use MSpirkov\Yii2\Web\RequestTrait;

class Request extends \yii\web\Request
{
    use RequestTrait;
}
```
