@php
    $defaultTags = [
        '自分',
        '学校',
        '仕事',
        '友達',
        '趣味',
        '遊び',
        '勉強',
        '恋愛',
        'スポーツ',
        'ゲーム',
        '音楽',
        'あずは',
    ];
@endphp

<div
    x-data="{
        tags: @js($defaultTags),
        selectedTags: @js(request('tags',[])),
        emotion: @js(request('emotion','')),

        toggleTag(tag) {
            if (this.selectedTags.includes(tag)) {
                this.selectedTags = this.selectedTags.filter(t => t !== tag);
            } else {
                this.selectedTags.push(tag);
            }
        }
    }"
    x-show="searchOpen"
    style="display: none;"
    class="fixed inset-0 z-[100]"
    @keydown.escape.window="searchOpen = false"
>

    <!-- 背景 -->
    <div
        class="absolute inset-0"
        style="background-color: rgba(0, 0, 0, 0.4);"
        @click="searchOpen = false"
        x-show="searchOpen"
        x-transition.opacity
    ></div>

    <!-- モーダル本体 -->
    <div
        x-show="searchOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-y-full"
        x-transition:enter-end="translate-y-0"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="translate-y-0"
        x-transition:leave-end="translate-y-full"
        class="absolute bottom-0 inset-x-0 top-[60px]
               bg-secondary rounded-t-[32px] p-6
               overflow-y-auto"
        role="dialog"
        aria-modal="true"
        aria-labelledby="search-title"
    >

    
        <div class="relative flex items-center justify-center mb-6">
            <h2 id="search-title" class="text-[12px]">
                投稿を絞り込む
            </h2>

            <button type="button" @click="searchOpen = false"
                class="absolute right-0">
                <x-lucide-x class="w-6 h-6 stroke-[1.0]"/>
            </button>
        </div>

        <form action="{{ route('home') }}" method="GET">

            <div class="mb-6">
                <label class="text-[14px]">キーワードで絞り込む</label>
                <div class="relative mt-2">
                    <input type="text" placeholder="キーワード" name="keyword" 
                    value="{{ request('keyword') }}"
                    class="w-full h-[50px] rounded-[10px] bg-white px-4 pr-10 font-semibold border-none outline-none">
                </div>
            </div>

            <div class="mb-6">
                <label class="text-[14px]">心の空模様</label>
                <input type="hidden" name="emotion" :value="emotion">
                <div class="mt-2 flex gap-2">
                    <button 
                        type="button"
                        @click="emotion = emotion == 'sun' ? '' : 'sun'"
                        :style="{
                            borderColor: emotion === 'sun' ? '#D35A0E' : '#FFFFFF'
                        }"
                        class="flex-1 h-[72px] rounded-[10px] bg-white font-semibold border-2 outline-none flex items-center justify-center">
                        <x-lucide-sun class="w-7 h-7 stroke-[1.0] text-[#D35A0E]"/>
                    </button>

                    <button 
                        type="button"
                        @click="emotion = emotion == 'rain' ? '' : 'rain'"
                        :style="{
                            borderColor: emotion === 'rain' ? '#D35A0E' : '#FFFFFF'
                        }"                   
                        class="flex-1 h-[72px] rounded-[10px] bg-white font-semibold border-2 outline-none flex items-center justify-center">
                        <x-lucide-cloud-rain class="w-7 h-7 stroke-[1.0] text-[#09438F]"/>
                    </button>

                    <button 
                        type="button"
                        @click="emotion = emotion == 'cloud' ? '' : 'cloud'"
                        :style="{
                            borderColor: emotion === 'cloud' ? '#D35A0E' : '#FFFFFF'
                        }"           
                        class="flex-1 h-[72px] rounded-[10px] bg-white font-semibold border-2 outline-none flex items-center justify-center">
                        <x-lucide-cloud class="w-7 h-7 stroke-[1.0] text-[#706E6E]"/>
                    </button>

                    <button 
                        type="button"
                        @click="emotion = emotion == 'lightning' ? '' : 'lightning'"
                        :style="{
                            borderColor: emotion === 'lightning' ? '#D35A0E' : '#FFFFFF'
                        }"                    
                        class="flex-1 h-[72px] rounded-[10px] bg-white font-semibold border-2 outline-none flex items-center justify-center">
                        <x-lucide-cloud-lightning class="w-7 h-7 stroke-[1.0] text-[#D7AB0F]"/>
                    </button> 

                </div>
            </div>

            <div class="mb-12">
                <label class="text-[14px]">タグ</label>

                <template x-for="tag in selectedTags" :key="tag">
                    <input type="hidden" name="tags[]" :value="tag">
                </template>

                <div class="grid grid-cols-4 gap-x-2 gap-y-[18px]">
                    <template x-for="tag in tags" :key="tag">
                        <button
                            type="button"
                            @click="toggleTag(tag)"
                            :class="selectedTags.includes(tag) ? '!bg-primary' : ''"
                            class="
                                flex h-[54px] w-full
                                items-center justify-center
                                rounded-[30px]
                                bg-white
                                text-[16px] font-semibold text-text
                                transition-colors duration-200
                            "
                        >
                            <span x-text="tag"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div>
                <button 
                    type="submit" 
                    class="w-full rounded-[30px] bg-primary py-3 text-[16px] font-semibold text-text"
                >
                    絞り込み
                </button>
            </div>
        </form>
    </div>
</div>
