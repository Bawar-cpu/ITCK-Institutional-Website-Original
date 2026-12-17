<div class="research-card bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200 dark:border-gray-700 opacity-0 translate-y-8 hover:-translate-y-2 group" data-category="{{ $category ?? 'general' }}">
    <!-- Header with default image -->
    <div class="h-48 relative overflow-hidden">
        <!-- Default research image -->
        <img src="{{ $image ?? 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80' }}"
             alt="{{ $title ?? 'Research Image' }}"
             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">

        <!-- Gradient overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

        <!-- Research icon overlay -->
        <div class="absolute inset-0 flex items-center justify-center opacity-20">
            <i class="{{ $icon ?? 'fas fa-flask' }} text-white text-6xl"></i>
        </div>

        <!-- Status Badge (optional) -->
        @if(isset($status))
        <div class="absolute top-4 left-4">
            <span class="px-3 py-1 rounded-full text-xs font-semibold text-white
                {{ $status == 'Published' ? 'bg-green-500' :
                   ($status == 'Completed' ? 'bg-blue-500' : 'bg-yellow-500') }}">
                {{ $status }}
            </span>
        </div>
        @endif

        <!-- Year badge -->
        <span class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm text-white px-3 py-1 rounded-full text-sm font-semibold">
            {{ $year ?? now()->format('Y') }}
        </span>

        <!-- Category overlay at bottom -->
        <div class="absolute bottom-4 left-4">
            <span class="badge-primary px-3 py-2 rounded-full text-sm font-medium text-white bg-white/20 backdrop-blur-sm border border-white/30">
                <i class="fas fa-tag mr-1"></i>
                {{ $badgeText ?? 'Research' }}
            </span>
        </div>

        <!-- Department badge at bottom right -->
        @if(isset($department))
        <div class="absolute bottom-4 right-4">
            <span class="badge-secondary px-3 py-2 rounded-full text-sm font-medium text-white bg-white/20 backdrop-blur-sm border border-white/30">
                <i class="fas fa-building mr-1"></i>
                {{ $department }}
            </span>
        </div>
        @endif
    </div>

    <div class="p-6">
        <!-- Title -->
        <h3 class="text-xl font-bold text-[#204C6F] dark:text-white line-clamp-2 mb-3 group-hover:text-[#42A7C6] dark:group-hover:text-[#42A7C6] transition-colors duration-300">
            {{ $title ?? 'Research Title' }}
        </h3>

        <!-- Description -->
        <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-3">
            {{ $description ?? 'Short description about this research area or project.' }}
        </p>

        <!-- Research Type and Tags -->
        <div class="flex flex-wrap gap-2 mb-4">
            @if(isset($researchType))
            <span class="badge-primary px-3 py-1 rounded-full text-xs font-medium flex items-center">
                <i class="fas fa-code mr-1"></i>
                {{ $researchType }}
            </span>
            @endif

            @if(isset($tags) && is_array($tags))
                @foreach(array_slice($tags, 0, 2) as $tag)
                <span class="badge-secondary px-3 py-1 rounded-full text-xs font-medium">
                    {{ $tag }}
                </span>
                @endforeach
                @if(count($tags) > 2)
                <span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 px-3 py-1 rounded-full text-xs font-medium">
                    +{{ count($tags) - 2 }} more
                </span>
                @endif
            @endif
        </div>

        <!-- Professor and Date Info -->
        <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400 mb-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-[#204C6F]/10 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-user-graduate text-[#204C6F] text-sm"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-700 dark:text-gray-300">{{ $professor ?? 'Prof. Unknown' }}</div>
                    <div class="text-xs text-gray-500">{{ $designation ?? 'Lead Researcher' }}</div>
                </div>
            </div>
            <div class="flex items-center">
                <div class="w-10 h-10 bg-[#42A7C6]/10 rounded-full flex items-center justify-center mr-3">
                    <i class="far fa-calendar-alt text-[#42A7C6] text-sm"></i>
                </div>
                <div class="text-right">
                    <div class="font-semibold text-gray-700 dark:text-gray-300">{{ $date ?? now()->format('M Y') }}</div>
                    <div class="text-xs text-gray-500">Last updated</div>
                </div>
            </div>
        </div>

        <!-- Progress bar (optional) -->
        @if(isset($progress))
        <div class="mb-4">
            <div class="flex justify-between text-xs text-gray-500 mb-2">
                <span class="font-medium">Research Progress</span>
                <span class="font-semibold text-[#204C6F]">{{ $progress }}% Complete</span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                <div class="bg-gradient-to-r from-[#204C6F] to-[#42A7C6] h-2.5 rounded-full transition-all duration-1000 ease-out"
                     style="width: {{ $progress }}%"></div>
            </div>
        </div>
        @endif

        <!-- Stats (optional) -->
        @if(isset($stats))
        <div class="grid grid-cols-3 gap-2 mb-4 text-center">
            @foreach($stats as $stat)
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-2">
                <div class="text-lg font-bold text-[#204C6F] dark:text-[#42A7C6]">{{ $stat['value'] }}</div>
                <div class="text-xs text-gray-500">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Action Links -->
        <div class="flex justify-between items-center pt-4 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ $link ?? '#' }}" class="group/main inline-flex items-center text-[#204C6F] dark:text-[#42A7C6] font-semibold hover:text-[#42A7C6] dark:hover:text-[#204C6F] transition-colors duration-300">
                <span>View Research Details</span>
                <i class="fas fa-arrow-right ml-2 group-hover/main:translate-x-1 transition-transform duration-300"></i>
            </a>

            <!-- Additional actions -->
            <div class="flex space-x-2">
                @if(isset($filePath))
                <a href="{{ $filePath }}" class="w-10 h-10 bg-[#204C6F]/10 hover:bg-[#204C6F]/20 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110 group/download"
                   title="Download Research Paper">
                    <i class="fas fa-download text-[#204C6F] group-hover/download:text-[#42A7C6] text-sm"></i>
                </a>
                @endif

                <button class="w-10 h-10 bg-[#42A7C6]/10 hover:bg-[#42A7C6]/20 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110 group/bookmark"
                        title="Save to Bookmarks">
                    <i class="far fa-bookmark text-[#42A7C6] group-hover/bookmark:text-[#204C6F] text-sm"></i>
                </button>

                <button class="w-10 h-10 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110 group/share"
                        title="Share Research">
                    <i class="fas fa-share-alt text-gray-600 dark:text-gray-300 group-hover/share:text-[#204C6F] text-sm"></i>
                </button>
            </div>
        </div>
    </div>
</div>
