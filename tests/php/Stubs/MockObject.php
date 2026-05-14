<?php

declare(strict_types=1);

namespace SilverStripe\DataObjectAuditor\Tests\Stubs;

use SilverStripe\Dev\TestOnly;
use SilverStripe\ORM\DataObject;

/**
 * Class MockObject
 */
class MockObject extends DataObject implements TestOnly
{
    private static string $table_name = 'MockObject';

    private static array $db = [
        'Field1' => 'Varchar(20)',
        'Field2' => 'Varchar(20)'
    ];
}
