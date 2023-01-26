# Development / Testing

A Dockerfile is provided for dev/testing in a container

## Testing
- connect to Tillo vpn to access dev reporting service API
- docker-compose up --build -d
- docker-compose exec reporting-api-client.package bash
- composer install
- composer test

## Once the work is merged into `master`
- The minor version will need to be stepped up
  - checkout to the master branch
  - `git tag` to list all tags
  - `git tag v1.x` to add a new tag version, where x is the next minor version number
  - `git push origin v1.x` x will need to be replaced with the actual number


# Installation
The Reporting Api Client package should be installed via [Composer](http://getcomposer.org/doc/00-intro.md).  
To get the latest package version, add the repository in your composer.json 

```json
"repositories": [
    {
      "type": "git",
      "url": "https://bitbucket.org/giftcartdev/reporting-api-client"
    },
  ],
```

Then execute this command from your project root:

```sh
composer require tillo/reporting-api-client
```

## Publishing in Laravel
Use following command to publish the configuration settings
If new reports have been added to the config file, add --force to overwrite the existing config

```sh
php artisan vendor:publish --tag=reporting-api-client-config 
```

This will create the `config/reporting-api-client.php` and `config/data` configuration files.

# End points
Source of truth for up to date report endpoints is:
- reporting db, report table

See also Reporting Service API postman collection

# Usage
Following these steps to accommodate a new report provided by the API.
- Note: report variants may share classes eg FilterData, Helpers, Enums

## In this repo
### config
- add a row to reporting-api-client/reports
### src
- add a corresponding Data/Filters/FilterData class
- add any new Enums your filter requires for validation
### tests
- add a Helper class which provides both a minimal and maximal query request for tests
- add a Unit test for the new report request data
