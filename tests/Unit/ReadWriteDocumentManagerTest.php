<?php

use DirectoryTree\OpenSearchAdapter\Documents\Document;
use DirectoryTree\OpenSearchAdapter\Documents\DocumentManagerInterface;
use DirectoryTree\OpenSearchAdapter\Documents\DocumentRouting;
use DirectoryTree\OpenSearchAdapter\Search\SearchRequest;
use DirectoryTree\OpenSearchAdapter\Testing\Fakes\FakeDocumentManager;
use DirectoryTree\OpenSearchScoutDriver\ReadWriteDocumentManager;

it('routes searches to the read document manager', function () {
    $reader = new FakeDocumentManager;
    $manager = new ReadWriteDocumentManager($reader, new FakeDocumentManager);

    $request = new SearchRequest([
        'match' => ['name' => 'John'],
    ]);

    $manager->search('clients', $request);

    $reader->assertSearched('clients', $request);
});

it('routes writes to the write document manager', function () {
    $writer = new FakeDocumentManager;
    $manager = new ReadWriteDocumentManager(new FakeDocumentManager, $writer);

    $documents = [new Document('1', ['name' => 'John'])];
    $routing = DocumentRouting::make('1', 'tenant');
    $query = ['match_all' => new stdClass];

    $manager->index('clients', $documents, true, $routing);
    $manager->delete('clients', ['1'], true, $routing);
    $manager->deleteByQuery('clients', $query, true);

    $writer->assertIndexed('clients', $documents, true, $routing)
        ->assertDeleted('clients', ['1'], true, $routing)
        ->assertDeletedByQuery('clients', $query, true);
});

it('does not route writes to the read document manager', function () {
    $reader = Mockery::spy(DocumentManagerInterface::class);
    $manager = new ReadWriteDocumentManager($reader, new FakeDocumentManager);

    $reader->shouldNotReceive('index', 'delete', 'deleteByQuery');

    $manager->index('clients', [new Document('1', ['name' => 'John'])]);
    $manager->delete('clients', ['1']);
    $manager->deleteByQuery('clients', ['match_all' => new stdClass]);
});

it('supports fluent chaining', function () {
    $manager = new ReadWriteDocumentManager(new FakeDocumentManager, new FakeDocumentManager);

    $result = $manager
        ->index('clients', [new Document('1', ['name' => 'John'])])
        ->delete('clients', ['1'])
        ->deleteByQuery('clients', ['match_all' => new stdClass]);

    expect($result)->toBe($manager);
});
