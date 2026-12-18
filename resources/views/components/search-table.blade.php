{{-- filepath: c:\laragon\www\simrs\resources\views\components\search-table.blade.php --}}
@props(['isSearching' => false, 'data' => [], 'columns' => [], 'clickEvent' => '', 'parameter' => null])
@if ($isSearching)
    <div class="w-100 shadow-sm table-responsive"
        style="position: absolute; z-index: 1000; background: white; border: 1px solid #ddd; max-height: 220px; overflow-y: auto;">
        <table class="table table-sm table-bordered table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    @foreach ($columns as $column)
                        <th>{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @if (!empty($data))
                    @foreach ($data as $item)
                        <tr style="cursor: pointer;"
                            wire:click="{{ $clickEvent }}({{ json_encode($item) }}{{ isset($parameter) ? ', ' . json_encode($parameter) : '' }})">
                            @foreach ($item as $value)
                                <td>{{ $value }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="{{ count($columns) }}" class="text-center">
                            Data tidak ditemukan.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
@endif
