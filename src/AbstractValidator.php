<?php

namespace Dashifen\Validator;

abstract class AbstractValidator implements ValidatorInterface
{
  /**
   * canValidate
   *
   * Returns true if this object can validate data identified by the field
   * label.
   *
   * @param string $field
   *
   * @return bool
   */
  public function canValidate(string $field): bool
  {
    return method_exists($this, $this->getValidationMethod($field));
  }
  
  /**
   * Returns the name of a method assumed to be defined within the concrete
   * extension of this abstract class that will validate data labeled by our
   * field parameter.
   *
   * @param string $field
   *
   * @return string
   */
  abstract protected function getValidationMethod(string $field): string;
  
  /**
   * Returns true if our value is valid.  Additional information to assist with
   * the validation of the value can follow the $value parameter and will be
   * accumulated into the $parameters array.  If $wholeArray is set, we treat
   * the array holistically; otherwise, we validate each member of the array
   * individually.
   *
   * @param string $field
   * @param mixed  $value
   * @param bool   $wholeArray
   * @param array  $parameters
   *
   * @return bool|null
   */
  public function isValid(string $field, mixed $value, bool $wholeArray = false, ...$parameters): ?bool
  {
    // if we can't validate this field, we return null.  the calling scope can
    // figure out what to do with that, and we neither want to confirm nor
    // deny that anything was validated.
    
    if (!$this->canValidate($field)) {
      return null;
    }
    
    // if $value is an array that we don't want to treat holistically, we want
    // to validate each member of the array.  array_all will help us with that,
    // but we need to construct the callback that it'll use as an anonymous
    // function because we want to splat $parameters as arguments to the
    // validation.  otherwise, we just pass $value to the validation routine
    // directly.
    
    $validation = $this->getValidationMethod($field);
    
    return is_array($value) && !$wholeArray
      ? array_all($value, fn($x) => $this->$validation($x, ...$parameters))
      : $this->$validation($value, ...$parameters);
  }
}
