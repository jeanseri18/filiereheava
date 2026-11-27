<form method="POST" action="{{ $action }}" onsubmit="return confirm('Supprimer définitivement ce fichier ?')">
    @csrf
    @method('DELETE')
    <button type="submit" @class(['ui-button ui-button-danger', 'ui-button-small' => $small ?? false]) aria-label="Supprimer {{ $name }}">
        <x-ui.icon name="trash" class="size-4" /> Supprimer
    </button>
</form>
