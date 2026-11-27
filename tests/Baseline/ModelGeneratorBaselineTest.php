<?php

use Illuminate\Filesystem\Filesystem;
use Orchestra\Testbench\TestCase as TestbenchTestCase;
use Reliese\Coders\CodersServiceProvider;

class ModelGeneratorBaselineTest extends TestbenchTestCase
{
    private const MIGRATIONS_PATH = __DIR__.'/Database/Migrations';

    protected function getPackageProviders($app)
    {
        return [
            CodersServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app)
    {
        $app['config']->set('database.default', 'mysql');
        $app['config']->set('database.connections.mysql', [
            'driver' => 'mysql',
            'host' => env('BASELINE_DB_HOST', '127.0.0.1'),
            'port' => env('BASELINE_DB_PORT', '33061'),
            'database' => env('BASELINE_DB_DATABASE', 'reliese_baseline'),
            'username' => env('BASELINE_DB_USERNAME', 'reliese'),
            'password' => env('BASELINE_DB_PASSWORD', 'secret'),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
            'engine' => 'InnoDB',
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->recreateDatabase();
    }

    public function test_default_profile_matches_baseline(): void
    {
        $output = $this->outputPath('default');
        $config = $this->modelsConfig($output);

        $this->app['config']->set('models', $config);
        $this->migrate();
        $this->generateModels();

        $this->assertMatchesBaseline($output, __DIR__.'/Snapshots/default');
    }

    public function test_custom_profile_matches_baseline(): void
    {
        $output = $this->outputPath('custom');
        $config = $this->modelsConfig($output);
        $database = $this->databaseName();

        $config['*']['base_files'] = true;
        $config['*']['hidden_in_base_files'] = true;
        $config['*']['fillable_in_base_files'] = true;
        $config['*']['with_property_constants'] = true;
        $config['*']['with_column_list'] = true;
        $config['*']['indent_with_space'] = 4;
        $config['*']['relation_name_strategy'] = 'foreign_key';
        $config['*']['table_prefix'] = 'prefixed_';
        $config['*']['model_names'] = [
            'legacy_invoices' => 'Invoice',
        ];
        $config['*']['override_pluralize_for'] = ['series'];

        $config[$database]['custom_timestamp_records'] = [
            'timestamps' => [
                'enabled' => true,
                'fields' => [
                    'CREATED_AT' => 'created_on',
                    'UPDATED_AT' => 'updated_on',
                ],
            ],
            'soft_deletes' => [
                'enabled' => true,
                'field' => 'removed_on',
            ],
        ];
        $config[$database]['camel_case_columns'] = [
            'snake_attributes' => false,
        ];
        $config[$database]['UPPERCASE_TABLES'] = [
            'lower_table_name_first' => true,
        ];
        $config[$database]['column_modifiers'] = [
            'connection' => true,
            'date_format' => 'U',
            'per_page' => 50,
        ];
        $config[$database]['series'] = [
            'qualified_tables' => true,
        ];

        $this->app['config']->set('models', $config);
        $this->migrate();
        $this->generateModels();

        $this->assertMatchesBaseline($output, __DIR__.'/Snapshots/custom');
    }

    public function test_only_filter_generates_selected_tables(): void
    {
        $output = $this->outputPath('only');
        $config = $this->modelsConfig($output);
        $config['*']['only'] = ['users'];

        $this->app['config']->set('models', $config);
        $this->migrate();
        $this->generateModels();

        $this->assertSame(['User.php'], array_keys($this->relativeFiles($output)));
    }

    public function test_single_table_option_generates_only_that_table(): void
    {
        $output = $this->outputPath('single');
        $config = $this->modelsConfig($output);

        $this->app['config']->set('models', $config);
        $this->migrate();

        $exitCode = $this->artisan('code:models', [
            '--connection' => 'mysql',
            '--schema' => $this->databaseName(),
            '--table' => 'users',
        ])->run();

        $this->assertSame(0, $exitCode, 'code:models failed.');
        $this->assertSame(['User.php'], array_keys($this->relativeFiles($output)));
    }

    private function modelsConfig(string $output): array
    {
        $config = require dirname(__DIR__, 2).'/config/models.php';

        $config['*']['path'] = $output;
        $config['*']['namespace'] = 'Baseline\Models';
        $config['*']['hints'] = true;
        $config['*']['enable_return_types'] = true;

        return $config;
    }

    private function generateModels(): void
    {
        $exitCode = $this->artisan('code:models', [
            '--connection' => 'mysql',
            '--schema' => $this->databaseName(),
        ])->run();

        $this->assertSame(0, $exitCode, 'code:models failed.');
    }

    private function migrate(): void
    {
        $exitCode = $this->artisan('migrate', [
            '--path' => self::MIGRATIONS_PATH,
            '--realpath' => true,
            '--force' => true,
        ])->run();

        $this->assertSame(0, $exitCode, 'Baseline migrations failed.');
    }

    private function recreateDatabase(): void
    {
        $connection = $this->app['config']->get('database.connections.mysql');
        $database = $connection['database'];

        if (! preg_match('/^[A-Za-z0-9_]+$/', $database)) {
            $this->fail("Unsupported baseline database name [{$database}].");
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;charset=%s',
            $connection['host'],
            $connection['port'],
            $connection['charset'] ?? 'utf8mb4'
        );

        try {
            $pdo = new PDO($dsn, $connection['username'], $connection['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        } catch (PDOException $exception) {
            $this->fail(
                "Baseline MySQL is not reachable at {$connection['host']}:{$connection['port']}. ".
                'Start it with "docker compose up -d --wait". '.$exception->getMessage()
            );
        }

        $pdo->exec("DROP DATABASE IF EXISTS `{$database}`");
        $pdo->exec("CREATE DATABASE `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }

    private function databaseName(): string
    {
        return $this->app['config']->get('database.connections.mysql.database');
    }

    private function outputPath(string $scenario): string
    {
        $path = __DIR__.'/Output/'.$scenario;

        if (is_dir($path)) {
            (new Filesystem())->deleteDirectory($path);
        }

        return $path;
    }

    private function assertMatchesBaseline(string $output, string $baseline): void
    {
        $actual = $this->relativeFiles($output);

        $this->assertNotEmpty($actual, 'The model generator did not produce any files.');

        foreach ($actual as $file => $content) {
            try {
                token_get_all($content, TOKEN_PARSE);
            } catch (ParseError $exception) {
                $this->fail("Generated model [{$file}] is not valid PHP: {$exception->getMessage()}");
            }
        }

        $baselineContents = [];

        if (is_dir($baseline)) {
            foreach ($this->relativeFiles($baseline) as $file => $content) {
                $baselineContents[$file] = $content;
            }
        }

        if ($this->updatingBaseline()) {
            (new Filesystem())->deleteDirectory($baseline);

            foreach ($actual as $file => $content) {
                $target = $baseline.'/'.$file;
                (new Filesystem())->ensureDirectoryExists(dirname($target));
                file_put_contents($target, $content);
            }

            $this->assertTrue(true, 'Baseline snapshots updated.');

            return;
        }

        $this->assertNotEmpty(
            $baselineContents,
            "No baseline snapshots found in [{$baseline}]. Run with BASELINE_UPDATE=1 to generate them."
        );
        $this->assertSame(
            array_keys($baselineContents),
            array_keys($actual),
            'The generated model file list differs from the baseline.'
        );

        foreach ($baselineContents as $file => $expected) {
            $this->assertSame(
                $expected,
                $actual[$file],
                "Generated model [{$file}] differs from the baseline."
            );
        }
    }

    /**
     * @return array<string, string>
     */
    private function relativeFiles(string $directory): array
    {
        if (! is_dir($directory)) {
            return [];
        }

        $files = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($directory) + 1));
            $files[$relative] = file_get_contents($file->getPathname());
        }

        ksort($files);

        return $files;
    }

    private function updatingBaseline(): bool
    {
        return getenv('BASELINE_UPDATE') === '1' || ($_SERVER['BASELINE_UPDATE'] ?? null) === '1';
    }
}