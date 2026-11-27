<span @class(['ui-badge', match ($scope) {
    \App\Enums\InventoryScope::It => 'ui-badge-success',
    \App\Enums\InventoryScope::Other => 'ui-badge-neutral',
    \App\Enums\InventoryScope::Review => 'ui-badge-warning',
}])>{{ $scope->label() }}</span>
