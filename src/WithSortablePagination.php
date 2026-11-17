<?php

declare(strict_types=1);

namespace VmEngine\WireUtil;

/**
 * Sortable column toggling, a sort-field whitelist and per-page selection for Livewire list
 * components. Changing the sort or the page size goes back to page 1; reset the page on your
 * own filter changes.
 *
 * Requires Livewire\WithPagination to be used alongside this trait.
 *
 * All three properties are client-writable, so query with validatedSortField(),
 * validatedSortDirection() and validatedPerPage(), never the raw properties.
 *
 * Override `allowedSortFields()` to declare which columns are sortable, and
 * `allowedPerPage()` to change the page sizes on offer.
 */
trait WithSortablePagination
{
    public string $sortField = 'id';

    public string $sortDirection = 'desc';

    public int $perPage = 15;

    /**
     * Columns the user is allowed to sort by.
     * Override in component to declare sortable columns.
     *
     * @return array<int, string>
     */
    protected function allowedSortFields(): array
    {
        return ['id'];
    }

    /**
     * Page sizes the user may pick; $perPage is client-writable, so anything else falls back.
     *
     * @return list<int>
     */
    protected function allowedPerPage(): array
    {
        return [10, 15, 25, 50];
    }

    /**
     * Toggle sort direction if clicking the same column,
     * otherwise switch to the new column with ascending order.
     */
    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
    }

    /**
     * Trait-scoped Livewire hook: back to page 1 when the page size changes.
     */
    public function updatedWithSortablePagination(string $property): void
    {
        if ($property === 'perPage') {
            $this->resetPage();
        }
    }

    /**
     * Return a validated sort field, falling back to 'id'
     * if the current value is not in the allowed list.
     */
    protected function validatedSortField(): string
    {
        $allowed = $this->allowedSortFields();

        return in_array($this->sortField, $allowed, true) ? $this->sortField : 'id';
    }

    /**
     * Return a validated sort direction ('asc' or 'desc').
     */
    protected function validatedSortDirection(): string
    {
        return in_array($this->sortDirection, ['asc', 'desc'], true)
            ? $this->sortDirection
            : 'desc';
    }

    /**
     * The page size to query with: $perPage when allowed, otherwise 15 (or the first allowed size).
     */
    protected function validatedPerPage(): int
    {
        $allowed = $this->allowedPerPage();

        if (in_array($this->perPage, $allowed, true)) {
            return $this->perPage;
        }

        return in_array(15, $allowed, true) || $allowed === [] ? 15 : $allowed[0];
    }
}
