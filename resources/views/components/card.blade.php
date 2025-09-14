<div class="flex justify-between items-center px-6 py-5">
    <div>
        {{$slot}}
    </div>
    <a href="{{$attributes->get('href')}}"
       class="bg-amber-300 text-gray-800 font-medium px-5 py-2 rounded-xl shadow-md hover:bg-red-400 hover:text-white transition">
        View Details
    </a>
</div>