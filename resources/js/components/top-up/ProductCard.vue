<script setup lang="ts">
import { computed } from 'vue';
import diamondImg from '../../../images/diamond.png?url';
import monthlyElitePassImg from '../../../images/monthly_elite_pass.png?url';
import weeklyDiamondPassImg from '../../../images/weekly_diamond_pass.png?url';
import weeklyElitePassImg from '../../../images/weekly_elite_pass.png?url';

export type TopUpProduct = {
    id: number;
    name: string;
    type: 'diamond' | 'pass';
    diamond_amount: number | null;
    price: number;
    sort_order: number;
};

const props = defineProps<{
    product: TopUpProduct;
    selected: boolean;
    showHot?: boolean;
    priceLabel: string;
}>();

const emit = defineEmits<{
    select: [id: number];
}>();

const productIconUrl = computed(() => {
    if (props.product.type === 'diamond') {
        return diamondImg;
    }

    const n = props.product.name.toLowerCase();
    if (n.includes('weekly') && n.includes('elite')) {
        return weeklyElitePassImg;
    }
    if (n.includes('monthly') && n.includes('elite')) {
        return monthlyElitePassImg;
    }
    if (n.includes('weekly') && n.includes('diamond')) {
        return weeklyDiamondPassImg;
    }

    return weeklyDiamondPassImg;
});
</script>

<template>
    <button
        type="button"
        class="group relative flex w-full flex-col gap-3 overflow-hidden rounded-2xl border p-4 text-left transition-all duration-300 ease-out focus-visible:ring-2 focus-visible:ring-cyan-400/80 focus-visible:outline-none md:p-5"
        :aria-pressed="selected"
        :class="
            selected
                ? 'border-cyan-400/90 bg-cyan-500/15 shadow-[0_0_32px_-4px_rgba(34,211,238,0.45)] ring-1 ring-cyan-400/50'
                : 'border-white/10 bg-white/5 hover:scale-[1.02] hover:border-cyan-400/35 hover:bg-white/[0.08] hover:shadow-[0_0_28px_-6px_rgba(34,211,238,0.35)] active:scale-[0.99]'
        "
        @click="emit('select', product.id)"
    >
        <div
            v-if="showHot"
            class="absolute top-3 right-3 rounded-full bg-gradient-to-r from-amber-500 to-orange-500 px-2 py-0.5 text-[10px] font-bold tracking-wide text-zinc-950 uppercase shadow-sm"
        >
            Hot
        </div>

        <div class="flex items-start gap-3">
            <div
                class="flex size-12 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-gradient-to-br p-1.5 shadow-inner md:size-14 md:p-2"
                :class="
                    product.type === 'pass'
                        ? 'from-fuchsia-500/30 to-violet-600/20'
                        : 'from-cyan-500/25 to-sky-700/20'
                "
            >
                <img
                    :src="productIconUrl"
                    :alt="product.name"
                    class="size-full max-h-10 max-w-10 object-contain md:max-h-11 md:max-w-11"
                    loading="lazy"
                    decoding="async"
                />
            </div>
            <div class="min-w-0 flex-1 pt-0.5">
                <p
                    class="line-clamp-2 text-sm leading-snug font-semibold text-white md:text-base"
                >
                    {{ product.name }}
                </p>
                <p
                    class="mt-2 text-lg font-extrabold tracking-tight text-cyan-300 md:text-xl"
                >
                    {{ priceLabel }}
                </p>
            </div>
        </div>

        <div
            class="pointer-events-none absolute inset-0 rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100"
            style="
                background: radial-gradient(
                    120% 80% at 50% 0%,
                    rgba(34, 211, 238, 0.12),
                    transparent 55%
                );
            "
        />
    </button>
</template>
