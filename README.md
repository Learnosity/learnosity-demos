# Learnosity API Demos

Jumpstart your integration of the Learnosity APIs into your learning platform.


## Overview

This repository has been designed to allow users to quickly view and interact with some of the core Learnosity APIs.

Each page shows a basic integration to a specific Learnosity API which you can utilize and learn from.

### Requirements

* PHP 8.1+
* You must be connected to the Internet to use this site

## Getting Started

The following shows you how to get the code in this repository up and running as
a stand-alone site.

First, get the code with

    git clone https://github.com/Learnosity/learnosity-demos.git

Note: To simplify the next steps, you'll need the `make` utility (usually available
in the development tools of your platform). If this option is not available to
you, see the next two sections, which show you how to start the demos site
manually.

The simple `Makefile` included with this project allows you to start one or the other
modes, by running either of the following commands from the `learnosity-demos` directory that was just created.

    make run-php  # See “Using PHP's native server” below to see what this does

You can then visit http://localhost:8080 in a browser.

Note: this demo site repo has been configured to run locally using the localhost hostname. The port may be changed as required, but the hostname must remain as localhost.

If port 8080 is already in use, you can specify a custom port instead, with

    make run-php PORT=8000  # Using custom port 8000

You would then be able visit http://localhost:8000 in a browser.

### Using PHP's native server

You can use PHP's built-in server to quickly get up and running.

    git clone https://github.com/Learnosity/learnosity-demos.git
    cd learnosity-demos
    php -S localhost:8080 --docroot www

## Consumer

This package comes with demo security (consumer) credentials. If you have your own consumer details (as provided by Learnosity) you may use them by editing ```lrn_config.php```


## Documentation

More API documentation is available at the [Learnosity Developer Documentation](https://help.learnosity.com/hc/en-us/categories/16266193425053)


## Running the tests

    make lint test

This checks PHP syntax and runs smoke tests that load every demo page and fail on any PHP warning, notice or deprecation. They need no network access. They run in a `php:8.3-cli` Docker container; use `PHP_VERSION=8.4` to try another version, or `LRN_DEMOS_NO_DOCKER=1` to use your local PHP instead.


## PHP dependency management using Composer

While this demonstration project ships with dependency libraries (such as the
[Learnosity SDK]) for ease of use, it is not recommended practice to do so on
production projects. The [composer] tool can be used for the purpose of
installing and upgrading third-party libraries.

See [composer-getting-started] for instructions on setting it up on your
platform. You can then try it out on this project, by running the following in
the `learnosity-demos` directory you cloned using `git` as detailed in the
previous sections.

    composer install # Reinstall dependencies as specified in the shipped composer.lock

    composer update # Upgrade dependencies according to constraints in composer.json

Note that the `make`-based instructions in the “Getting Started” section take
care of the following for you.

For simplicity, the `get-composer.php` script can be used to fetch a
local version of composer. It will be named `composer.phar`, and will have to be
called as `./composer.phar` instead of just `composer`.

If using macOS, you can set up [Homebrew] to install php and composer.

    brew install php
    brew install composer


[Learnosity SDK]: https://github.com/Learnosity/learnosity-sdk-php
[homebrew]: https://brew.sh/
[composer]: https://getcomposer.org
[composer-getting-started]: https://getcomposer.org/doc/00-intro.md
