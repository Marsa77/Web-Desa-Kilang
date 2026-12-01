{{-- Table Component - Modern Premium Enterprise Style --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-gray-950">
                    {{ $thead }}
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                {{ $tbody }}
            </tbody>
        </table>
    </div>
    @isset($footer)
        <div class="border-t border-gray-100 bg-gray-50 px-6 py-4">
            {{ $footer }}
        </div>
    @endisset
</div>