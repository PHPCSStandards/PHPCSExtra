<?php

/*
 * Both properties set to skip.
 * Testing that the sniff is *not* triggered.
 */

// phpcs:set Universal.UseStatements.TrailingComma singleLine skip
// phpcs:set Universal.UseStatements.TrailingComma multiLine skip

use Vendor\{ClassA, ClassB,};

// Resetting to the default values.
// phpcs:set Universal.UseStatements.TrailingComma singleLine forbid
// phpcs:set Universal.UseStatements.TrailingComma multiLine enforce
