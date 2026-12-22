<?php

namespace DirectoryTree\OpenSearchScoutDriver;

use BadMethodCallException;
use DirectoryTree\OpenSearchAdapter\Documents\DocumentManager;
use DirectoryTree\OpenSearchAdapter\Documents\DocumentManagerInterface;
use DirectoryTree\OpenSearchAdapter\Indices\IndexManager;
use DirectoryTree\OpenSearchAdapter\Indices\IndexManagerInterface;
use DirectoryTree\OpenSearchClient\OpenSearchManager;
use DirectoryTree\OpenSearchScoutDriver\Factories\DocumentFactory;
use DirectoryTree\OpenSearchScoutDriver\Factories\DocumentFactoryInterface;
use DirectoryTree\OpenSearchScoutDriver\Factories\ModelFactory;
use DirectoryTree\OpenSearchScoutDriver\Factories\ModelFactoryInterface;
use DirectoryTree\OpenSearchScoutDriver\Factories\SearchRequestFactory;
use DirectoryTree\OpenSearchScoutDriver\Factories\SearchRequestFactoryInterface;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Laravel\Scout\Builder;
use Laravel\Scout\EngineManager;

/**
 * Registers the OpenSearch Scout driver package.
 */
class OpenSearchScoutServiceProvider extends ServiceProvider
{
    /**
     * Register the package services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/opensearch-scout.php', 'opensearch-scout');

        $this->app->bind(ModelFactoryInterface::class, ModelFactory::class);
        $this->app->bind(SearchRequestFactoryInterface::class, SearchRequestFactory::class);

        $this->app->bind(DocumentFactoryInterface::class, function (Application $app) {
            return new DocumentFactory($app->make('config')->get('scout.soft_delete', false));
        });

        $this->app->singleton(DocumentManagerInterface::class, function (Application $app) {
            [$read, $write] = $this->connectionNames($app);

            $manager = $app->make(OpenSearchManager::class);

            $readClient = $manager->connection($read);

            $readManager = new DocumentManager($readClient);

            if ($read === $write) {
                return $readManager;
            }

            $writeClient = $manager->connection($write);

            return $readClient === $writeClient
                ? $readManager
                : new ReadWriteDocumentManager($readManager, new DocumentManager($writeClient));
        });

        $this->app->singleton(IndexManagerInterface::class, function (Application $app) {
            [, $write] = $this->connectionNames($app);

            return new IndexManager($app->make(OpenSearchManager::class)->connection($write));
        });

        $this->app->bind(Engine::class, function (Application $app) {
            return new Engine(
                $app->make(ModelFactoryInterface::class),
                $app->make(IndexManagerInterface::class),
                $app->make(DocumentManagerInterface::class),
                $app->make(DocumentFactoryInterface::class),
                $app->make(SearchRequestFactoryInterface::class),
                $app->make('config')->get('opensearch-scout.refresh_documents', false),
            );
        });
    }

    /**
     * Bootstrap the package services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/opensearch-scout.php' => config_path('opensearch-scout.php'),
        ]);

        $this->app->make(EngineManager::class)->extend('opensearch', function (Application $app) {
            return $app->make(Engine::class);
        });

        $this->registerBuilderMacros();
    }

    /**
     * Register OpenSearch Scout builder macros.
     */
    protected function registerBuilderMacros(): void
    {
        if (Builder::hasMacro('cursorPaginate')) {
            return;
        }

        Builder::macro('cursorPaginate', function ($perPage = null, string $cursorName = 'cursor', $cursor = null) {
            /** @var Builder $this */
            $engine = $this->engine();

            if (! $engine instanceof Engine) {
                throw new BadMethodCallException('Scout cursor pagination is only available for the OpenSearch engine.');
            }

            return $engine->cursorPaginate($this, $perPage, $cursorName, $cursor)->appends('query', $this->query);
        });
    }

    /**
     * Resolve the read and write connection names.
     *
     * @return array{string|null, string|null}
     */
    protected function connectionNames(Application $app): array
    {
        $connection = $app->make('config')->get('opensearch-scout.connection');

        return is_array($connection)
            ? [$connection['read'] ?? null, $connection['write'] ?? null]
            : [$connection, $connection];
    }
}
