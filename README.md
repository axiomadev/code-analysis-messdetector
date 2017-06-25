Package with PHP MessDetector Rulesets for Axioma Development Process
=====================================================================

_*Developed by Axioma*_

_Version 1.0 ([last commit](http://lab.axioma.lv/code-analysis/messdetector/commit/15867610685235e0d35f61e5a88ce381f1cbda15))_

Installation
------------

1. Put into `repositories` section of `composer.json` such lines for using `packages.axioma.lv` library

```json

{
  "repositories": [
    {
      "type": "composer",
      "url": "http://packages.axioma.lv"
    }
  ]
}

```

2. Put into `require-dev` section of `composer.json` file lines for including `codesniffer` package dependency:

```json

{
	"require-dev": {
		"axioma/messdetector": "dev-master"
	}
}

```

3. Or run cli command

```bash

$ composer require --dev axioma/messdetector:dev-master

```

Package Usage
-------------
[Setting up package](http://lab.axioma.lv/library/axioma-docs/blob/master/code/gitlab-ci-configuration.md#setting-up)

Documentation
-------------
- [Axioma's Autochecking Tool Documentation](http://lab.axioma.lv/library/axioma-docs/blob/master/code/autochecking.md)
- [Axioma's PHP Standard](http://lab.axioma.lv/library/axioma-docs/blob/master/code/standards-php.md)

Description
-----------

###### Links

- [Standard that cover this package](http://lab.axioma.lv/library/axioma-docs/blob/master/code/autochecking.md#codesniffer)
- [PHPMD Usage](http://lab.axioma.lv/library/axioma-docs/blob/master/code/autochecking.md#manual-usage)
- [PHPMD Configuration](http://lab.axioma.lv/library/axioma-docs/blob/master/code/autochecking.md#phpmd-config)
- [List of Implemented Rules](http://lab.axioma.lv/library/axioma-docs/blob/master/code/autochecking.md#list-of-rules-1)
- [Resolving Conflicts with Standard and Project Requirements](http://lab.axioma.lv/library/axioma-docs/blob/master/code/autochecking.md#phpmd-1)