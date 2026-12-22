<?php

declare(strict_types=1);

use SanderMuller\PhpstanPreset\Preset;

return Preset::package()
    ->withBootstrapFiles(['phpstan-bootstrap.php'])
    ->withPaths([
        'src',
        'tests',
        'workbench',
        '.config',
    ])
    ->withParameters([
        'phpVersion' => [
            'min' => 80400,
            'max' => 80599,
        ],
        'symplify' => [
            'naming' => true,
            'complexity' => true,
            'configurable' => true,
            'static' => true,
        ],
        'type_perfect' => ['narrow_param' => false],
    ])
    // SHA-1 in the tree fingerprint is git's blob FORMAT, not a security
    // hash. The entry for a path has to equal the one git wrote into the
    // index, or staging a file would move the digest for a change to
    // nothing. Git hashes the files themselves (attributes and filters can
    // rewrite the bytes on the way in, so the working copy is not always
    // what git hashed); this covers the one case git cannot be asked about,
    // a symlink, whose blob is simply its target path and which no filter
    // touches. `TreeFingerprintTest` pins the equality both ways.
    ->withIgnoredError(identifier: 'disallowed.function', message: '#^Calling hash(_init)?\\(\\) is forbidden#', paths: ['src/Runner/GitTreeFingerprint.php'])
    // Signals are this class's whole job: stopping a step stops the processes
    // it started, and signal 0 asks whether a run's server is still alive.
    ->withIgnoredError(identifier: 'disallowed.function', message: '#^Calling posix_kill\\(\\) is forbidden#', paths: ['src/Runner/ProcessTree.php'])
    // Naming rules symplify/phpstan-rules added in 14.16. Every public
    // contract, the shared tool trait, the exception classes and the test
    // base would have to be renamed or moved, and each of those is a break
    // for every consumer that implements or catches them.
    ->withIgnoredError(identifier: 'symplify.explicitInterfaceSuffixName', reportUnmatched: false)
    ->withIgnoredError(identifier: 'symplify.explicitTraitSuffixName', reportUnmatched: false)
    ->withIgnoredError(identifier: 'symplify.explicitAbstractPrefixName', reportUnmatched: false)
    ->withIgnoredError(identifier: 'symplify.requireExceptionNamespace', reportUnmatched: false)
    ->withIgnoredError(identifier: 'symplify.classNameRespectsParentSuffix', reportUnmatched: false)
    ->build();
