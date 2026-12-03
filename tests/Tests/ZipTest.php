<?php

namespace Spatie\PersonalDataExport\Tests\Tests;

use PHPUnit\Framework\Attributes\Test;
use Spatie\PersonalDataExport\Tests\TestCase;
use Spatie\PersonalDataExport\Zip;
use Spatie\TemporaryDirectory\TemporaryDirectory;
use ZipArchive;

class ZipTest extends TestCase
{
    #[Test]
    public function it_can_add_a_single_file_path_as_a_string()
    {
        $temporaryDirectory = (new TemporaryDirectory())->create();

        try {
            $filePath = $temporaryDirectory->path('hello.txt');
            file_put_contents($filePath, 'hello');

            $zip = (new Zip($temporaryDirectory->path('export.zip')))
                ->add($filePath, $temporaryDirectory->path())
                ->close();

            $this->assertFileExists($zip->path());
            $this->assertGreaterThan(0, $zip->size());

            $archive = new ZipArchive();
            $this->assertTrue($archive->open($zip->path()));
            $this->assertSame('hello', $archive->getFromName('hello.txt'));
            $archive->close();
        } finally {
            $temporaryDirectory->delete();
        }
    }

    #[Test]
    public function it_does_not_count_non_existent_files()
    {
        $temporaryDirectory = (new TemporaryDirectory())->create();

        try {
            $zip = (new Zip($temporaryDirectory->path('empty.zip')))
                ->add([$temporaryDirectory->path('missing.txt')], $temporaryDirectory->path())
                ->close();

            $this->assertSame(0, $zip->size());
        } finally {
            $temporaryDirectory->delete();
        }
    }
}
