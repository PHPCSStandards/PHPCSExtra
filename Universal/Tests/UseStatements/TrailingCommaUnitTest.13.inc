<?php

// Intentional parse error (group use statement containing a token which cannot be part of the imports).
// This should be the only test in the file.
// Testing that the sniff is *not* triggered.

use Vendor\Package\{ClassA, $b,};
