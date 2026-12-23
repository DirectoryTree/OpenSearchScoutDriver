<?php

namespace DirectoryTree\OpenSearchScoutDriver;

use DirectoryTree\OpenSearchAdapter\Documents\DocumentManagerInterface;
use DirectoryTree\OpenSearchAdapter\Documents\DocumentRouting;
use DirectoryTree\OpenSearchAdapter\Search\SearchRequest;
use DirectoryTree\OpenSearchAdapter\Search\SearchResponse;

class ReadWriteDocumentManager implements DocumentManagerInterface
{
    /**
     * Create a new document manager that delegates read / write to separate document managers.
     */
    public function __construct(
        protected DocumentManagerInterface $read,
        protected DocumentManagerInterface $write,
    ) {}

    /**
     * {@inheritDoc}
     */
    public function index(string $index, array $documents, bool $refresh = false, ?DocumentRouting $routing = null): static
    {
        $this->write->index($index, $documents, $refresh, $routing);

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function delete(string $index, array $ids, bool $refresh = false, ?DocumentRouting $routing = null): static
    {
        $this->write->delete($index, $ids, $refresh, $routing);

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function deleteByQuery(string $index, array $query, bool $refresh = false): static
    {
        $this->write->deleteByQuery($index, $query, $refresh);

        return $this;
    }

    /**
     * {@inheritDoc}
     */
    public function search(string $index, SearchRequest $request): SearchResponse
    {
        return $this->read->search($index, $request);
    }
}
