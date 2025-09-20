# My Symfony Application

This is a basic Symfony application structure.

## Project Structure

```
my-symfony-app
├── config
│   └── routes.yaml
├── public
│   └── index.php
├── src
│   └── Controller
│       └── DefaultController.php
├── templates
│   └── base.html.twig
├── tests
│   └── DefaultControllerTest.php
├── var
├── vendor
├── composer.json
└── README.md
```

## Installation

To install the project, run the following command:

```
composer install
```

## Usage

To start the application, use the built-in PHP server:

```
php -S localhost:8000 -t public
```

Visit `http://localhost:8000` in your browser to see the application in action.

## Testing

To run the tests, use the following command:

```
php bin/phpunit
```

## License

This project is licensed under the MIT License.