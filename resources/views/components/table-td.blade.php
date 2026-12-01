@props(["class" => "", "center" => false])
<td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap {{ $center ? "text-center" : "" }} {{ $class }}">
    {{ $slot }}
</td>
