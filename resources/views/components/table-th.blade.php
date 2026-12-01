@props(["class" => "", "center" => false])
<th class="px-6 py-4 {{ $center ? "text-center" : "text-left" }} text-xs font-semibold text-white uppercase tracking-wider {{ $class }}">
    {{ $slot }}
</th>
