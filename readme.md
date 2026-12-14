# Validators

The purpose of the interface and abstract object herein is to homogenize the way that data is validated across my other projects.  That said, y'all are welcome to use them, too.

## Installation

`composer require dashifen/validator`

## Usage

You can either extend the `AbstractValidator` object or simply implement the `AbstractInterface` on your own.  The interface defines two methods: 

1. `canValidate` - returns a Boolean value to tell the calling scope if data can be validated based on a `$field` parameter.
2. `isValid` - returns a Boolean regarding the validity of a `$value` based on its `$field` label. 

The `AbstractValidator` implements both of these for you while requiring that you define a third method: a protected `getValidationMethod` method.  It returns the name of another method that is assumed to be in the same object that can validate data labeled by `$field`.

## Example

In this example, we're assuming that the naming convention for the application's fields is to use kebab-case.     

```php
class Validator extends AbstractValidator 
{
  protected function getValidationMethod(string $field): string 
  {
    // to convert a kebab-case $field to a function name, we want to 
    // convert it to StudlyCaps.  so, first, we convert from kebab-case to 
    // camelCase and then we ucfirst() the camelCase string to make it 
    // studly.  finally, we add the word "validate."  Thus, a usa-phone 
    // field becomes usaPhone, then UsaPhone, and finally we return 
    // validateUsaPhone.

    $camelCase = preg_replace_callback("/-([a-z])/", function (array $matches): string {
      return strtoupper($matches[1]);
    }, $field);
    
    return "validate" . ucfirst($camelCase);
  }

  private function validateUsaPhone(string $phone): bool 
  {
    // USA phone numbers should have 11 digits beginning with a 1 or 10
    // digits if it doesn't include the country code.  we'll remove
    // anything that's not a number, then verify that what we have matches
    // those criteria.
        
    $digits = preg_replace('/\D/', '', trim($phone));
    $digitCount = strlen($digits);
        
    return ($digitCount === 11 && str_starts_with($digits, 1)) || $digitCount === 10;        
  }
}
```
