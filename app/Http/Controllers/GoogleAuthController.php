<?php

namespace App\\Http\\Controllers;

/**
 * Backward-compatible controller alias.
 *
 * All Google authentication logic now lives in the hardened V1 controller so
 * legacy routes cannot retain a weaker role check or token issuance flow.
 */
class GoogleAuthController extends \\App\\Http\\Controllers\\Api\\V1\\Auth\\GoogleAuthController
{
}
