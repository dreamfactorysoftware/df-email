## DreamFactory Email Services

> **Note:** This repository contains the email code of the DreamFactory platform. 
If you want the full DreamFactory platform, visit the main [DreamFactory repository](https://github.com/dreamfactorysoftware/dreamfactory).


## Overview

DreamFactory is a secure, self-hosted enterprise data access platform that provides governed API access to any data source, connecting enterprise applications and on-prem LLMs with role-based access and identity passthrough.

## Turning off all scripting

With `DF_SCRIPTING_DISABLE=all` (or `true`, `1`, `yes`, `on`), a local email service uses the mail command of the instance
(`SENDMAIL_DEFAULT_COMMAND`, or the standard sendmail command). A `command` in the service configuration is then
refused with a 503 when the configuration is saved and when mail is sent; leave it empty. With the setting unset, or
naming only some engines, the command works as before.

## Documentation

Documentation for the platform can be found on the [DreamFactory wiki](http://wiki.dreamfactory.com).

## Installation

For more information, see the [full platform repository](https://github.com/dreamfactorysoftware/dreamfactory).


Edit your project’s composer.json to require the following package.

	“require”:{
		"dreamfactory/df-email": "~0.8.0"
	}

Save your composer.json and do a "composer update" to install the package.

## Feedback and Contributions

* Feedback is welcome in the form of pull requests and/or issues.
* Contributions should generally follow the strategy outlined in ["Contributing to a project"](https://help.github.com/articles/fork-a-repo#contributing-to-a-project)
* All pull requests must be in a ["git flow"](https://github.com/nvie/gitflow) feature branch and formatted as [PSR-2 compliant](http://www.php-fig.org/psr/psr-2/) to be considered.

### License

The DreamFactory email services are open-sourced software available for use under the [Apache Version 2.0 license](http://www.apache.org/licenses/LICENSE-2.0).
