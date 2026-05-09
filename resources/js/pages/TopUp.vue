<script setup lang="ts">
import ProductCard, {
    type TopUpProduct,
} from '@/components/top-up/ProductCard.vue';
import { Toaster } from '@/components/ui/sonner';
import { products as apiProducts } from '@/routes/api';
import { store as orderStore } from '@/routes/orders';
import { useDebounceFn } from '@vueuse/core';
import { Head, Link, useForm, useHttp } from '@inertiajs/vue3';
import {
    Check,
    ChevronRight,
    CircleDot,
    ImagePlus,
    Loader2,
    Search,
    ShieldCheck,
    Sparkles,
} from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import topupHeroUrl from '../../images/topup-hero.webp?url';

type TabKey = 'diamond' | 'pass';

const tab = ref<TabKey>('diamond');
const searchRaw = ref('');
const search = ref('');
const updateSearch = useDebounceFn(() => {
    search.value = searchRaw.value.trim().toLowerCase();
}, 280);
watch(searchRaw, () => {
    void updateSearch();
});

const loadingProducts = ref(true);
const products = ref<TopUpProduct[]>([]);
const selectedId = ref<number | null>(null);

const http = useHttp<Record<string, never>, { data: TopUpProduct[] }>({});

const form = useForm({
    product_id: null as number | null,
    game_user_id: '',
    server_id: '',
    screenshot: null as File | null,
});

watch(selectedId, (id) => {
    form.product_id = id;
});

const filteredProducts = computed(() => {
    return products.value.filter((p) => {
        if (p.type !== tab.value) {
            return false;
        }
        if (!search.value) {
            return true;
        }
        return p.name.toLowerCase().includes(search.value);
    });
});

const selectedProduct = computed(
    () => products.value.find((p) => p.id === selectedId.value) ?? null,
);

const priceLabel = (price: number) =>
    `${new Intl.NumberFormat('en-MM').format(price)} Ks`;

const step1Done = computed(() => selectedId.value !== null);
const step2Done = computed(
    () =>
        form.game_user_id.trim().length > 0 && form.server_id.trim().length > 0,
);
const step3Done = computed(() => form.screenshot instanceof File);

const screenshotPreview = ref<string | null>(null);

watch(
    () => form.screenshot,
    (file) => {
        if (screenshotPreview.value) {
            URL.revokeObjectURL(screenshotPreview.value);
        }
        screenshotPreview.value =
            file instanceof File ? URL.createObjectURL(file) : null;
    },
);

onBeforeUnmount(() => {
    if (screenshotPreview.value) {
        URL.revokeObjectURL(screenshotPreview.value);
    }
});

function onScreenshotChange(e: Event) {
    const input = e.target as HTMLInputElement;
    const file = input.files?.[0];
    form.screenshot = file ?? null;
    form.clearErrors('screenshot');
}

function clearScreenshot() {
    form.screenshot = null;
}

const confirmOpen = ref(false);
const checkoutRef = ref<HTMLElement | null>(null);

function scrollToCheckout() {
    checkoutRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function openConfirm() {
    if (!step1Done.value || !step2Done.value || !step3Done.value) {
        toast.error('Complete each step before confirming your order.');
        return;
    }
    confirmOpen.value = true;
}

function closeConfirm() {
    if (form.processing) {
        return;
    }
    confirmOpen.value = false;
}

function submitOrder() {
    form.post(orderStore.url(), {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            confirmOpen.value = false;
            selectedId.value = null;
            form.reset();
            searchRaw.value = '';
            search.value = '';
        },
        onError: () => {
            toast.error('Something is missing or invalid. Check the fields below.');
        },
    });
}

onMounted(async () => {
    loadingProducts.value = true;
    try {
        const res = await http.get(apiProducts.url());
        products.value = res.data;
    } catch {
        toast.error('Could not load packs. Please refresh the page.');
    } finally {
        loadingProducts.value = false;
    }
});

const steps = computed(() => [
    { n: 1, label: 'Pack', done: step1Done.value },
    { n: 2, label: 'Player', done: step2Done.value },
    { n: 3, label: 'Proof', done: step3Done.value },
    { n: 4, label: 'Confirm', done: confirmOpen.value },
]);
</script>

<template>
    <div>
        <Head title="Mobile Legends Top-Up" />

        <Toaster />

        <div
            class="dark min-h-screen bg-zinc-950 text-zinc-100 antialiased selection:bg-cyan-500/30 selection:text-white"
        >
            <div
                class="pointer-events-none fixed inset-0 overflow-hidden opacity-70"
                aria-hidden="true"
            >
                <div
                    class="absolute -top-40 -left-32 h-96 w-96 rounded-full bg-cyan-500/20 blur-3xl"
                />
                <div
                    class="absolute top-1/3 -right-24 h-80 w-80 rounded-full bg-fuchsia-600/15 blur-3xl"
                />
                <div
                    class="absolute bottom-0 left-1/2 h-64 w-[120%] -translate-x-1/2 bg-gradient-to-t from-zinc-950 via-zinc-950/80 to-transparent"
                />
            </div>

            <div class="relative z-10 pb-36 md:pb-28">
                <header
                    class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 pt-5 pb-2 md:px-6"
                >
                    <div
                        class="flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs font-medium text-zinc-300 backdrop-blur-md"
                    >
                        <ShieldCheck class="size-3.5 text-emerald-400" />
                        Manual verify · Same-day
                    </div>
                </header>

                <section
                    class="mx-auto mt-4 max-w-5xl px-4 md:mt-8 md:px-6"
                    aria-labelledby="hero-heading"
                >
                    <div
                        class="relative min-h-[14rem] overflow-hidden rounded-3xl border border-white/10 shadow-2xl shadow-cyan-500/10 ring-1 ring-white/5 md:min-h-0 md:p-10 p-6"
                    >
                        <div
                            class="pointer-events-none absolute inset-0 bg-cover bg-center bg-no-repeat"
                            :style="{ backgroundImage: `url(${topupHeroUrl})` }"
                            aria-hidden="true"
                        />
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-br from-zinc-950/95 via-zinc-950/80 to-cyan-950/75"
                            aria-hidden="true"
                        />
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-tr from-cyan-500/20 via-transparent to-fuchsia-600/15"
                            aria-hidden="true"
                        />
                        <div
                            class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_80%_60%_at_50%_0%,rgba(34,211,238,0.12),transparent_55%)]"
                            aria-hidden="true"
                        />
                        <div
                            class="relative flex flex-col gap-4 backdrop-blur-[2px] md:flex-row md:items-end md:justify-between"
                        >
                            <div class="max-w-xl space-y-3">
                                <p
                                    class="inline-flex items-center gap-2 rounded-full border border-cyan-400/25 bg-cyan-500/10 px-3 py-1 text-xs font-semibold tracking-wide text-cyan-200 uppercase"
                                >
                                    <Sparkles class="size-3.5" />
                                    MLBB Diamonds & passes
                                </p>
                                <h1
                                    id="hero-heading"
                                    class="text-3xl font-black tracking-tight text-white md:text-4xl"
                                >
                                    Top up in seconds.
                                    <span
                                        class="bg-gradient-to-r from-cyan-300 to-fuchsia-300 bg-clip-text text-transparent"
                                    >
                                        Play without pause.
                                    </span>
                                </h1>
                                <p class="text-sm leading-relaxed text-zinc-400 md:text-base">
                                    Mobile Legends Diamond များကို မြန်ဆန်စွာ ဝယ်ယူနိုင်ပါသည် ⚡
                                    <br><br>
                                    သင့်၏ Mobile Legends User ID နှင့် Server ကို ဖြည့်သွင်းပါ၊
                                    လိုချင်သော Diamond ပမာဏကို ရွေးချယ်ပြီး ငွေပေးချေမှုကို ပြုလုပ်လိုက်ပါ။
                                    ထို့နောက် Diamond များကို သင့်အကောင့်ထဲသို့ အမြန်ဆုံး ထည့်သွင်းပေးပါမည်။
                                    <br><br>
                                    ⚠️ Diamond မဝင်သေးပါက ဂိမ်းမှထွက်ပြီး ပြန်ဝင်ကြည့်ပါ။
                                    <br><br>
                                    💳 ငွေပေးချေမှုများ
                                    WavePay, KBZPay တို့ဖြင့် အလွယ်တကူ ပေးချေနိုင်ပါသည်။
                                    <br><br>
                                    🔒 လုံခြုံမှု
                                    Credit Card အချက်အလက်များ၊ Account Login မလိုအပ်ပါ။
                                </p>
                            </div>
                            <div
                                class="hidden shrink-0 rounded-2xl border border-white/15 bg-zinc-950/50 p-4 text-right shadow-lg shadow-black/20 backdrop-blur-md md:block"
                            >
                                <p class="text-xs text-zinc-500">⚡ ချက်ချင်း ဝန်ဆောင်မှုပေးသည်</p>
                                <p class="text-lg font-bold text-white">မြန်ဆန်ပြီး လုံခြုံသော Top-Up</p>
                                <p class="text-xs text-zinc-500">Login မလို • လွယ်ကူသော ငွေပေးချေမှု</p>
                            </div>
                        </div>
                    </div>
                </section>

                <div
                    class="sticky top-0 z-30 border-b border-white/5 bg-zinc-950/80 backdrop-blur-xl md:top-0"
                >
                    <div class="mx-auto max-w-5xl space-y-3 px-4 py-3 md:px-6 md:py-4">
                        <div class="flex gap-2 md:gap-3">
                            <button
                                type="button"
                                class="min-h-12 flex-1 rounded-2xl border px-3 text-sm font-semibold transition-all md:min-h-11 md:px-4 md:text-base"
                                :class="
                                    tab === 'diamond'
                                        ? 'border-cyan-400/50 bg-cyan-500/15 text-white shadow-[0_0_20px_-4px_rgba(34,211,238,0.4)]'
                                        : 'border-white/10 bg-white/5 text-zinc-400 hover:border-white/20 hover:text-white'
                                "
                                @click="tab = 'diamond'"
                            >
                                💎 Diamonds
                            </button>
                            <button
                                type="button"
                                class="min-h-12 flex-1 rounded-2xl border px-3 text-sm font-semibold transition-all md:min-h-11 md:px-4 md:text-base"
                                :class="
                                    tab === 'pass'
                                        ? 'border-fuchsia-400/50 bg-fuchsia-500/15 text-white shadow-[0_0_20px_-4px_rgba(217,70,239,0.35)]'
                                        : 'border-white/10 bg-white/5 text-zinc-400 hover:border-white/20 hover:text-white'
                                "
                                @click="tab = 'pass'"
                            >
                                🎁 Passes
                            </button>
                        </div>
                        <div class="relative">
                            <Search
                                class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-zinc-500"
                            />
                            <input
                                v-model="searchRaw"
                                type="search"
                                autocomplete="off"
                                placeholder="Search packs…"
                                class="h-12 w-full rounded-2xl border border-white/10 bg-white/5 py-2 pr-3 pl-10 text-sm text-white placeholder:text-zinc-500 focus:border-cyan-400/50 focus:ring-2 focus:ring-cyan-500/30 focus:outline-none md:h-11"
                            />
                        </div>
                    </div>
                </div>

                <section
                    class="mx-auto max-w-5xl px-4 py-6 md:px-6 md:py-8"
                    aria-label="Product packs"
                >
                    <div
                        v-if="loadingProducts"
                        class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4 lg:grid-cols-4"
                    >
                        <div
                            v-for="i in 8"
                            :key="i"
                            class="h-36 animate-pulse rounded-2xl bg-white/5 md:h-40"
                        />
                    </div>

                    <div
                        v-else-if="filteredProducts.length === 0"
                        class="rounded-2xl border border-dashed border-white/15 bg-white/[0.03] py-16 text-center text-sm text-zinc-500"
                    >
                        No packs match your search in this tab.
                    </div>

                    <div
                        v-else
                        class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-4 lg:grid-cols-4"
                    >
                        <ProductCard
                            v-for="p in filteredProducts"
                            :key="p.id"
                            :product="p"
                            :selected="selectedId === p.id"
                            :show-hot="p.type === 'pass'"
                            :price-label="priceLabel(p.price)"
                            @select="selectedId = $event"
                        />
                    </div>
                </section>

                <section
                    id="checkout"
                    ref="checkoutRef"
                    class="mx-auto max-w-5xl px-4 pb-8 md:px-6"
                    aria-labelledby="checkout-heading"
                >
                    <div
                        class="rounded-3xl border border-white/10 bg-white/[0.04] p-5 shadow-xl backdrop-blur-xl md:p-8"
                    >
                        <div class="mb-6 flex flex-wrap items-center gap-2">
                            <template v-for="(s, idx) in steps" :key="s.n">
                                <div
                                    class="flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-semibold md:text-sm"
                                    :class="
                                        s.done
                                            ? 'border-emerald-400/40 bg-emerald-500/10 text-emerald-200'
                                            : 'border-white/10 bg-white/5 text-zinc-500'
                                    "
                                >
                                    <span
                                        class="flex size-5 items-center justify-center rounded-full bg-zinc-800 text-[10px] text-white md:size-6 md:text-xs"
                                    >
                                        <Check v-if="s.done" class="size-3" />
                                        <span v-else>{{ s.n }}</span>
                                    </span>
                                    {{ s.label }}
                                </div>
                                <ChevronRight
                                    v-if="idx < steps.length - 1"
                                    class="hidden size-4 text-zinc-600 md:block"
                                />
                            </template>
                        </div>

                        <h2
                            id="checkout-heading"
                            class="text-xl font-bold text-white md:text-2xl"
                        >
                            Order details
                        </h2>
                        <p class="mt-1 text-sm text-zinc-500">
                            သင်၏ Mobile Legends User ID ကို ရယူရန် - ဂိမ်း၏ ပင်မမျက်နှာပြင်တွင် အပေါ်ဘက် ဘယ်ဘက်ရှိ Profile ပုံကို နှိပ်ပါ။ "အခြေခံအချက်အလက် (Basic Info)" သို့ ဝင်ပါ။ သင့်နာမည်အောက်တွင် User ID ကို တွေ့နိုင်ပါသည်။ User ID ကို အပြည့်အစုံဖြည့်ပါ။ ဥပမာ - 12345678(1234)
                        </p>

                        <div class="mt-6 grid gap-5 md:grid-cols-2">
                            <div class="space-y-2">
                                <label
                                    for="game_user_id"
                                    class="text-xs font-semibold tracking-wide text-zinc-400 uppercase"
                                >
                                    အသုံးပြုသူ ID
                                </label>
                                <input
                                    id="game_user_id"
                                    v-model="form.game_user_id"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="e.g. 123456789"
                                    class="min-h-12 w-full rounded-xl border px-4 text-base text-white placeholder:text-zinc-600 focus:outline-none md:min-h-11 md:text-sm"
                                    :class="
                                        form.errors.game_user_id
                                            ? 'border-red-500/60 bg-red-500/10 focus:ring-2 focus:ring-red-500/40'
                                            : 'border-white/10 bg-zinc-900/50 focus:border-cyan-400/50 focus:ring-2 focus:ring-cyan-500/25'
                                    "
                                    @change="form.clearErrors('game_user_id')"
                                />
                                <p
                                    v-if="form.errors.game_user_id"
                                    class="text-xs text-red-400"
                                >
                                    {{ form.errors.game_user_id }}
                                </p>
                            </div>
                            <div class="space-y-2">
                                <label
                                    for="server_id"
                                    class="text-xs font-semibold tracking-wide text-zinc-400 uppercase"
                                >
                                    ဇုန် ID
                                </label>
                                <input
                                    id="server_id"
                                    v-model="form.server_id"
                                    type="text"
                                    inputmode="numeric"
                                    autocomplete="off"
                                    placeholder="e.g. 1234"
                                    class="min-h-12 w-full rounded-xl border px-4 text-base text-white placeholder:text-zinc-600 focus:outline-none md:min-h-11 md:text-sm"
                                    :class="
                                        form.errors.server_id
                                            ? 'border-red-500/60 bg-red-500/10 focus:ring-2 focus:ring-red-500/40'
                                            : 'border-white/10 bg-zinc-900/50 focus:border-cyan-400/50 focus:ring-2 focus:ring-cyan-500/25'
                                    "
                                    @change="form.clearErrors('server_id')"
                                />
                                <p v-if="form.errors.server_id" class="text-xs text-red-400">
                                    {{ form.errors.server_id }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 space-y-2">
                            <label
                                class="text-xs font-semibold tracking-wide text-zinc-400 uppercase"
                            >
                                WavePay / KBZPay ပြေစာပုံ တင်ပါ
                            </label>
                            <label
                                class="flex min-h-[11rem] cursor-pointer flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed px-4 py-8 transition-colors md:min-h-44"
                                :class="
                                    form.errors.screenshot
                                        ? 'border-red-500/50 bg-red-500/5'
                                        : 'border-white/15 bg-zinc-900/40 hover:border-cyan-400/35 hover:bg-zinc-900/60'
                                "
                            >
                                <ImagePlus class="size-10 text-zinc-500" />
                                <div class="text-center">
                                    <p class="text-sm font-semibold text-white">
                                        ပေးချေမှုပြေစာဖိုင်ကို တင်ရန် နှိပ်ပါ
                                    </p>
                                    <p class="mt-1 text-xs text-zinc-500">
                                        ပုံဖိုင်များ (JPG, PNG, WebP) • အများဆုံး 5MB
                                    </p>
                                </div>
                                <input
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
                                    class="sr-only"
                                    @change="onScreenshotChange"
                                />
                            </label>
                            <div
                                v-if="screenshotPreview"
                                class="flex items-center gap-3 rounded-xl border border-white/10 bg-zinc-900/50 p-3"
                            >
                                <img
                                    :src="screenshotPreview"
                                    alt="Payment proof preview"
                                    class="size-16 rounded-lg object-cover ring-1 ring-white/10"
                                />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-white">
                                        {{ form.screenshot?.name }}
                                    </p>
                                    <button
                                        type="button"
                                        class="mt-1 text-xs font-semibold text-red-400 hover:text-red-300"
                                        @click="clearScreenshot"
                                    >
                                        Remove
                                    </button>
                                </div>
                            </div>
                            <p v-if="form.errors.screenshot" class="text-xs text-red-400">
                                {{ form.errors.screenshot }}
                            </p>
                        </div>

                        <p v-if="form.errors.product_id" class="mt-4 text-sm text-red-400">
                            {{ form.errors.product_id }}
                        </p>

                        <button
                            type="button"
                            class="mt-8 flex min-h-14 w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-cyan-500 to-sky-500 text-base font-bold text-zinc-950 shadow-lg shadow-cyan-500/25 transition hover:brightness-110 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-50 md:min-h-12 md:max-w-xs md:text-sm"
                            :disabled="
                                !step1Done || !step2Done || !step3Done || form.processing
                            "
                            @click="openConfirm"
                        >
                            ယခု ဝယ်ယူမည်
                            <ChevronRight class="size-5" />
                        </button>
                    </div>
                </section>
            </div>

            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="confirmOpen"
                    class="fixed inset-0 z-50 flex flex-col justify-end bg-black/70 p-0 backdrop-blur-sm md:items-center md:justify-center md:p-6"
                    role="presentation"
                    @click.self="closeConfirm"
                >
                    <Transition
                        enter-active-class="transition duration-300 ease-out"
                        enter-from-class="translate-y-full opacity-0 md:translate-y-4 md:scale-95"
                        enter-to-class="translate-y-0 opacity-100 md:scale-100"
                        leave-active-class="transition duration-200 ease-in"
                        leave-from-class="translate-y-0 opacity-100 md:scale-100"
                        leave-to-class="translate-y-full opacity-0 md:translate-y-4 md:scale-95"
                    >
                        <div
                            v-if="confirmOpen"
                            class="max-h-[90vh] w-full overflow-y-auto rounded-t-3xl border border-white/10 bg-zinc-900 p-6 shadow-2xl md:max-w-md md:rounded-3xl md:p-8"
                            role="dialog"
                            aria-modal="true"
                            aria-labelledby="confirm-title"
                            @click.stop
                        >
                            <div class="mx-auto mb-4 hidden h-1 w-12 rounded-full bg-zinc-700 md:block" />

                            <h3
                                id="confirm-title"
                                class="text-lg font-bold text-white md:text-xl"
                            >
                                သင့်အော်ဒါကို အတည်ပြုပါ
                            </h3>
                            <p class="mt-1 text-sm text-zinc-500">
                                သင့်ပေးချေမှုကို အကောင့်အချက်အလက်များနှင့် ကိုက်ညီစွာ စစ်ဆေးပြီး အော်ဒါကို ဆောင်ရွက်ပေးပါမည်။
                            </p>

                            <dl
                                class="mt-6 space-y-3 rounded-2xl border border-white/10 bg-zinc-950/50 p-4 text-sm"
                            >
                                <div class="flex justify-between gap-4">
                                    <dt class="text-zinc-500">Pack</dt>
                                    <dd class="text-right font-semibold text-white">
                                        {{ selectedProduct?.name }}
                                    </dd>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-zinc-500">စျေးနှုန်း</dt>
                                    <dd class="text-right font-bold text-cyan-300">
                                        {{
                                            selectedProduct
                                                ? priceLabel(selectedProduct.price)
                                                : '—'
                                        }}
                                    </dd>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-zinc-500">အသုံးပြုသူ ID</dt>
                                    <dd class="font-mono text-xs text-white">
                                        {{ form.game_user_id }}
                                    </dd>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-zinc-500">ဇုန် ID</dt>
                                    <dd class="font-mono text-xs text-white">
                                        {{ form.server_id }}
                                    </dd>
                                </div>
                            </dl>

                            <div
                                v-if="screenshotPreview"
                                class="mt-4 overflow-hidden rounded-xl border border-white/10"
                            >
                                <img
                                    :src="screenshotPreview"
                                    alt=""
                                    class="max-h-40 w-full object-cover"
                                />
                            </div>

                            <div class="mt-6 flex flex-col gap-3 md:flex-row-reverse">
                                <button
                                    type="button"
                                    class="flex min-h-14 flex-1 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-500 to-cyan-500 font-bold text-zinc-950 disabled:opacity-60"
                                    :disabled="form.processing"
                                    @click="submitOrder"
                                >
                                    <Loader2
                                        v-if="form.processing"
                                        class="size-5 animate-spin"
                                    />
                                    <CircleDot v-else class="size-5" />
                                    {{ form.processing ? 'လုပ်ဆောင်နေပါသည်...' : 'အတည်ပြုမည်' }}
                                </button>
                                <button
                                    type="button"
                                    class="min-h-14 flex-1 rounded-2xl border border-white/15 font-semibold text-zinc-300 hover:bg-white/5"
                                    :disabled="form.processing"
                                    @click="closeConfirm"
                                >
                                    နောက်သို့ 
                                </button>
                            </div>
                        </div>
                    </Transition>
                </div>
            </Transition>

            <div
                v-if="selectedProduct"
                class="fixed right-0 bottom-0 left-0 z-40 border-t border-white/10 bg-zinc-950/95 px-4 pt-3 shadow-[0_-8px_32px_rgba(0,0,0,0.45)] backdrop-blur-xl md:px-6"
                style="padding-bottom: max(0.75rem, env(safe-area-inset-bottom))"
            >
                <div
                    class="mx-auto flex max-w-5xl items-center gap-3 md:justify-between"
                >
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-bold tracking-wider text-zinc-500 uppercase">
                            Selected pack
                        </p>
                        <p class="truncate text-sm font-semibold text-white md:text-base">
                            {{ selectedProduct.name }}
                        </p>
                        <p class="text-lg font-black text-cyan-300 md:text-xl">
                            {{ priceLabel(selectedProduct.price) }}
                        </p>
                    </div>
                    <button
                        type="button"
                        class="flex min-h-12 shrink-0 items-center justify-center rounded-2xl bg-white/10 px-5 text-sm font-bold text-white ring-1 ring-white/15 transition hover:bg-white/15 active:scale-[0.98] md:min-h-11"
                        @click="scrollToCheckout"
                    >
                        Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
