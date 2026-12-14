<?php

namespace Dashifen\Validator;

interface ValidatorInterface
{
  /**
   * Returns true if this object can validate data identified by the field
   * label.
   *
   * @param string $field
   *
   * @return bool
   */
  public function canValidate(string $field): bool;
  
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
  public function isValid(string $field, mixed $value, bool $wholeArray = false, ...$parameters): ?bool;
}
