@if($objets->total() > 0)
    <div class="pagination-wrapper">
        {{ $objets->appends(request()->query())->links('pagination::bootstrap-4') }}
        <div class="pagination-info">
            Affichage de {{ $objets->firstItem() }} à {{ $objets->lastItem() }} sur {{ $objets->total() }} objet(s)
        </div>
    </div>
@endif

