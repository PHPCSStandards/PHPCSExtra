<?php
/**
 * PHPCSExtra, a collection of sniffs and standards for use with PHP_CodeSniffer.
 *
 * @package   PHPCSExtra
 * @copyright 2020 PHPCSExtra Contributors
 * @license   https://opensource.org/licenses/LGPL-3.0 LGPL3
 * @link      https://github.com/PHPCSStandards/PHPCSExtra
 */

namespace PHPCSExtra\Modernize\Sniffs\Numbers;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Util\Tokens;
use PHPCSUtils\Tokens\Collections;
use PHPCSUtils\Utils\ControlStructures;
use PHPCSUtils\Utils\Numbers;

/**
 * Forbid the use of the alternative syntax for control structures.
 *
 * @since 1.x.x
 */
final class ExplicitOctalSniff implements Sniff
{

    /**
     * Returns an array of tokens this test wants to listen for.
     *
     * @since 1.x.x
     *
     * @return array<int|string>
     */
    public function register()
    {
        return [\T_LNUMBER];
    }

    /**
     * Processes this test, when one of its tokens is encountered.
     *
     * @since 1.x.x
     *
     * @param \PHP_CodeSniffer\Files\File $phpcsFile The file being scanned.
     * @param int                         $stackPtr  The position of the current token
     *                                               in the stack passed in $tokens.
     *
     * @return void
     */
    public function process(File $phpcsFile, $stackPtr)
    {
        $tokens = $phpcsFile->getTokens();

        if (Numbers::isOctalInt($tokens[$stackPtr]['content']) === false) {
            // We're only interested in octals.
            return;
        }

        $numberInfo = Numbers::getCompleteNumber($phpcsFile, $stackPtr);
        if (\stripos($numberInfo['content'], '0o') === 0) {
            // Using explicit octal notation.
            return;
        }

        $phpcsFile->addError(
            'Let\'s have a look at octal. Found: %s',
            $stackPtr,
            'Found',
            [$numberInfo['orig_content']]
        );

        // Skip past the parts we've already taken into account to prevent double reporting.
        return ($numberInfo['last_token'] + 1);
    }
}
