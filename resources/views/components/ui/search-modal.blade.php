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
        selectedTags: [],
        weather: null,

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

        <div class="mb-6">
            <label class="text-[14px]">キーワードで絞り込む</label>
            <div class="relative mt-2">
                <input placeholder="キーワード" name="keyword" 
                class="w-full h-[50px] rounded-[10px] bg-white px-4 pr-10 font-semibold border-none outline-none">
            </div>
        </div>

        <div class="mb-6">
            <label class="text-[14px]">心の空模様</label>
            <div class="mt-2 flex gap-2">
                <button class="flex-1 h-[72px] rounded-[10px] bg-white font-semibold border-none outline-none flex items-center justify-center">
                    <x-lucide-sun class="w-7 h-7 stroke-[1.0] text-[#D35A0E]"/>
                </button>
                <button class="flex-1 h-[72px] rounded-[10px] bg-white font-semibold border-none outline-none flex items-center justify-center">
                    <x-lucide-cloud-rain class="w-7 h-7 stroke-[1.0] text-[#09438F]"/>
                </button>
                <button class="flex-1 h-[72px] rounded-[10px] bg-white font-semibold border-none outline-none flex items-center justify-center">
                    <x-lucide-cloud class="w-7 h-7 stroke-[1.0] text-[#706E6E]"/>
                </button>
                <button class="flex-1 h-[72px] rounded-[10px] bg-white font-semibold border-none outline-none flex items-center justify-center">
                    <x-lucide-cloud-lightning class="w-7 h-7 stroke-[1.0] text-[#D7AB0F]"/>
                </button> 
            </div>
        </div>

        <div class="mb-12">
            <label class="text-[14px]">タグ</label>
            <div class="grid grid-cols-4 gap-x-2 gap-y-[18px]">
            <template x-for="tag in tags" x-bind:key="tag">
                <button
                    type="button"
                    x-on:click="toggleTag(tag)"
                    x-bind:class="{
                        '!bg-primary': selectedTags.includes(tag)
                    }"
                    class="
                        flex h-[46px] w-full
                        items-center justify-center
                        rounded-[30px]
                        bg-white
                        text-[14px] font-semibold text-text
                        transition-colors duration-200
                    "
                >
                    <span x-text="tag"></span>
                </button>
            </template>
            </div>
        </div>

        <div>
            <button type="button" class="w-full rounded-[30px] bg-primary py-3 text-[16px] font-semibold text-text">
                絞り込み
            </button>
        </div>
    </div>
</div>
