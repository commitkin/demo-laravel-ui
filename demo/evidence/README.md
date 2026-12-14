# Evidence for the PHPUnit replay

* [Demo PR](https://github.com/commitkin/demo-phpunit/pull/1) and [production Commitkin check](https://github.com/commitkin/demo-phpunit/pull/1/checks?check_run_id=151349719856)
* [Production comparison](commitkin.log) and [separate local control](fixture-fix.log)
* [Local comparison](local.log), [fixture-only patch](fixture.patch) and [published release comparison](releases.log)

The upstream [June 12 topic patch](https://github.com/sebastianbergmann/phpunit/commit/b15dadf8ffd2bcdd1a1845fe19c58c2f7ce64067) and the [June 17 single landed commit](https://github.com/sebastianbergmann/phpunit/commit/43c2cd7b96ee1e800b35e4df23b419a88b53111d) have the same stable patch ID for src/Framework/TestCase.php, bb76fdd5b9fb286b6615552cbfbd780607d68a6d. The landed commit closed #6742 on top of a3469ae104990f25cc5ce11d50b1a8571a37b5de. No 13.2 tag contains the method. The first containing release is [13.3.0](https://github.com/sebastianbergmann/phpunit/releases/tag/13.3.0). The 11.5.58 and 12.5.48 tag snapshots also lack it.

Each producer commit is an upstream git archive. The original and demo src tree IDs agree.

| Side | Upstream | Demo | src tree |
| --- | --- | --- | --- |
| Base | a3469ae10499 | fe05be2175ae | 9079cf0c18099e40a0daa71808519f8e8ebfa667 |
| Change | 43c2cd7b96ee | 8e3f6e890bb5 | 97c12bc14d00ea407dcb4e8fa5f2b11263098196 |

Composer uses the lock's 13.3.0 version label for both 13.3-dev source builds. Its ZIP hashes are specific to each build. Compare the installed tree hashes across builds and the ZIP hashes within a run. The adapter verifies every installed target file against its ZIP, checks other packages against their locked sources and hashes their metadata and installed files. The child reports the reflected TestCase source path and hash. Its tree fingerprint hashes the JSON mapping of relative paths to SHA256 digests in sorted order.

The published release check changes only phpunit/phpunit in the reconstructed lock, using Composer update phpunit/phpunit:13.2.6 for the older release. It runs the original file directly on Linux x86-64 with PHP 8.5.13. The release date of 13.2.6 was July 28, 2026. Version 13.3.0 shipped August 7. [Laravel UI #301](https://github.com/laravel/ui/pull/301) reported the collision with 13.4 on December 4.

We rebuilt the control ZIP from the proposed merge tarball. Its SHA256 matches both production failures exactly. The earlier local comparison used git archive timestamps and has a different ZIP hash, with identical installed trees and dependency fingerprints.
