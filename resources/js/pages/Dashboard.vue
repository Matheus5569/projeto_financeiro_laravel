<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const page = usePage() as any

const totalEntradas = page.props.totalEntradas
const totalSaidas = page.props.totalSaidas
const ultimosMovimentos = page.props.ultimosMovimentos

const saldo = totalEntradas - totalSaidas
</script>

<template>

    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">

        <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4">

            <!-- CARDS -->
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">

                <!-- ENTRADAS -->
                <div class="rounded-xl border border-green-200 bg-green-50 p-6 shadow-sm">

                    <h3 class="text-sm text-muted-foreground">
                        Total de Entradas
                    </h3>

                    <p class="text-3xl font-bold text-green-600 mt-2">
                        R$ {{ totalEntradas }}
                    </p>

                </div>

                <!-- SAIDAS -->
                <div class="rounded-xl border border-red-200 bg-red-50 p-6 shadow-sm">

                    <h3 class="text-sm text-muted-foreground">
                        Total de Saídas
                    </h3>

                    <p class="text-3xl font-bold text-red-600 mt-2">
                        R$ {{ totalSaidas }}
                    </p>

                </div>

                <!-- SALDO -->
                <div class="rounded-xl border border-blue-200 bg-blue-50 p-6 shadow-sm">

                    <h3 class="text-sm text-muted-foreground">
                        Saldo
                    </h3>

                    <p class="text-3xl font-bold mt-2" :class="saldo >= 0 ? 'text-green-600' : 'text-red-600'">
                        R$ {{ saldo }}
                    </p>

                </div>

            </div>

            <!-- TABELA MOVIMENTOS -->
            <div class="rounded-xl border p-6 shadow-sm">

                <h2 class="text-lg font-semibold mb-4">
                    Últimos Movimentos
                </h2>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead>

                            <tr class="text-left border-b text-muted-foreground">

                                <th class="pb-3">Data</th>
                                <th>Tipo</th>
                                <th>Empresa</th>
                                <th>Conta</th>
                                <th class="text-right">Valor</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr v-for="mov in ultimosMovimentos" :key="mov.id_movimento"
                                class="border-b hover:bg-muted/40 transition">

                                <td class="py-3">
                                    {{ mov.data_movimento }}
                                </td>

                                <td>

                                    <span v-if="mov.tipo_movimento == 1"
                                        class="px-2 py-1 rounded-md text-xs font-medium bg-green-100 text-green-700">
                                        Entrada
                                    </span>

                                    <span v-else
                                        class="px-2 py-1 rounded-md text-xs font-medium bg-red-100 text-red-700">
                                        Saída
                                    </span>

                                </td>

                                <td>
                                    {{ mov.empresa?.nome_empresa }}
                                </td>

                                <td>
                                    {{ mov.conta?.banco_conta }}
                                </td>

                                <td class="font-semibold text-right"
                                    :class="mov.tipo_movimento == 1 ? 'text-green-600' : 'text-red-600'">

                                    <span v-if="mov.tipo_movimento == 1">+</span>
                                    <span v-else>-</span>

                                    R$ {{ mov.valor_movimento }}

                                </td>

                            </tr>

                            <tr v-if="ultimosMovimentos.length === 0">

                                <td colspan="5" class="text-center py-8 text-muted-foreground">
                                    Nenhum movimento encontrado
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </AppLayout>

</template>