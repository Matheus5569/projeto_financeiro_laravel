<script setup lang="ts">
import { Head, usePage, router, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Icon from '@/components/Icon.vue';
import { Helper } from '@/Utils/Helper';
import movimento from '@/routes/movimento';
import AcoesTabelaMovimento from '@/components/botoes/AcoesTabelaMovimento.vue';
import Badge from '@/components/ui/badge/Badge.vue';


type Movimento = Record<string, any>;

const page = usePage();

const movimentosList = computed<Movimento[]>(() => {
    return page.props.movs ?? [];
});


const contasList = computed<Record<string, any>[]>(() => {
    return Array.isArray(page.props.contas) ? page.props.contas : [];
});

const empresasList = computed<Record<string, any>[]>(() => {
    return Array.isArray(page.props.empresas) ? page.props.empresas : [];
});

const categoriasList = computed<Record<string, any>[]>(() => {
    return Array.isArray(page.props.categorias) ? page.props.categorias : [];
});

// Filtros
const filtroTipo = ref<string | null>(null);
const filtroConta = ref<number | null>(null);
const filtroEmpresa = ref<number | null>(null);

const movimentosFiltrados = computed(() => {
    return movimentosList.value.filter((mov) => {
        const matchTipo = !filtroTipo.value || mov.tipo_movimento == filtroTipo.value;
        const matchConta = !filtroConta.value || mov.id_conta === filtroConta.value;
        const matchEmpresa = !filtroEmpresa.value || mov.id_empresa === filtroEmpresa.value;
        return matchTipo && matchConta && matchEmpresa;
    });
});


</script>

<template>

    <Head title="Movimentos" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Heading title="Movimentos" description="Lista de movimentos financeiros" />

            <!-- Botão Novo -->
            <div class="md:grid-cols-4 grid-cols-1">
                <Link :href="movimento.persistir()">
                    <Button class="bg-yellow-400 text-black hover:bg-yellow-500">
                        <Icon name="plus" />
                        Novo Movimento
                    </Button>
                </Link>
            </div>

            <!-- Filtros -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="flex flex-col gap-1">
                    <span class="text-sm text-muted-foreground">Tipo</span>
                    <Select v-model="filtroTipo">
                        <SelectTrigger class="h-10 w-full">
                            <SelectValue placeholder="Todos os tipos" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="null">Todos os tipos</SelectItem>
                            <SelectItem value="1">Entrada</SelectItem>
                            <SelectItem value="2">Saída</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-sm text-muted-foreground">Conta</span>
                    <Select v-model="filtroConta">
                        <SelectTrigger class="h-10 w-full">
                            <SelectValue placeholder="Todas as contas" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="null">Todas as contas</SelectItem>
                            <SelectItem v-for="conta in contasList" :key="conta.id_conta" :value="conta.id_conta">
                                {{ conta.banco_conta }} - {{ conta.agencia_conta }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div class="flex flex-col gap-1">
                    <span class="text-sm text-muted-foreground">Empresa</span>
                    <Select v-model="filtroEmpresa">
                        <SelectTrigger class="h-10 w-full">
                            <SelectValue placeholder="Todas as empresas" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="null">Todas as empresas</SelectItem>
                            <SelectItem v-for="empresa in empresasList" :key="empresa.id_empresa"
                                :value="empresa.id_empresa">
                                {{ empresa.nome_empresa }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </div>

            <!-- Tabela -->
            <div class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4">
                <Table v-if="movimentosFiltrados.length > 0">
                    <TableHeader>
                        <TableRow>
                            <TableHead>Data</TableHead>
                            <TableHead>Tipo</TableHead>
                            <TableHead>Conta</TableHead>
                            <TableHead>Empresa</TableHead>
                            <TableHead>Categoria</TableHead>
                            <TableHead>Valor</TableHead>
                            <TableHead>Ações</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="mov in movimentosFiltrados" :key="mov.id_movimento">
                            <TableCell>{{ Helper.formatarDataPtBr(mov.data_movimento) }}</TableCell>
                            <TableCell>
                                <Badge :class="mov.tipo_movimento == 1
                                    ? 'bg-green-200 border-green-300 text-black'
                                    : 'bg-red-200 border-red-300 text-black'" variant="outline" class="font-medium">
                                    {{ mov.tipo_movimento == 1 ? 'Entrada' : 'Saída' }}
                                </Badge>
                            </TableCell>
                            <TableCell>{{ mov.conta?.banco_conta }} / {{ mov.conta?.agencia_conta }}</TableCell>
                            <TableCell>{{ mov.empresa?.nome_empresa }}</TableCell>
                            <TableCell>{{ mov.categoria?.nome_categoria }}</TableCell>
                            <TableCell :class="mov.tipo_movimento == 1 ? 'text-green-600' : 'text-red-600'">
                                {{ mov.valor_movimento}}
                            </TableCell>
                            <TableCell>
                                <AcoesTabelaMovimento :movimento="mov" />
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
                <div v-else class="flex h-full w-full flex-col items-center justify-center gap-4 py-20">
                    <Icon name="wallet" class="h-16 w-16 text-muted-foreground" />
                    <p class="text-muted-foreground">Nenhum movimento encontrado.</p>
                </div>
            </div>
        </div>



    </AppLayout>
</template>