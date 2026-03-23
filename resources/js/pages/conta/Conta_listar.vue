<script setup lang="ts">
import Heading from '@/components/Heading.vue'
import Icon from '@/components/Icon.vue'
import AcoesTabelaConta from '@/components/botoes/AcoesTabelaConta.vue'

import { Button } from '@/components/ui/button'

import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue
} from '@/components/ui/select'

import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow
} from '@/components/ui/table'

import AppLayout from '@/layouts/AppLayout.vue'
import { Head, usePage } from '@inertiajs/vue3'

import { computed, ref } from 'vue'
import ModalConta from '@/components/modal/ModalConta.vue'
import { Helper } from '@/Utils/Helper'

type Conta = Record<string, any>

const page = usePage()

const contasList = computed<Conta[]>(() => {
    return page.props.contas ?? []
})
/* ================= FILTROS ================= */
const filtroBanco = ref<string | null>(null)
const filtroTipo = ref<string | null>(null)

const contasFiltradas = computed(() => {

    return contasList.value.filter((conta) => {

        const matchBanco =
            !filtroBanco.value || conta.banco_conta === filtroBanco.value

        const matchTipo =
            !filtroTipo.value || conta.tipo_conta === filtroTipo.value

        return matchBanco && matchTipo

    })
})
const bancosUnicos = computed(() => {
    return [...new Set(contasList.value.map(c => c.banco_conta))]
})
/* ================= MODAL ================= */
const modalOpen = ref(false)
const contaSelecionada = ref<Conta | null>(null)

function abrirModalCriar() {

    contaSelecionada.value = null
    modalOpen.value = true
}
function abrirModalEditar(conta: Conta) {

    contaSelecionada.value = conta
    modalOpen.value = true

}

function formatarSaldo(valor: number) {

    if (!valor) {
        return 'R$ 0,00'
    }
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(valor)
}
</script>
<template>

    <Head title="Contas" />
    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Heading title="Contas Bancárias" description="Lista de contas cadastradas" />
            <!-- BOTÃO -->
            <div class="md:grid-cols-4 grid-cols-1">
                <Button @click="abrirModalCriar" class="bg-yellow-400 text-black hover:bg-yellow-500">
                    <Icon name="plus" />
                    Nova Conta
                </Button>
            </div>
            <!-- FILTROS -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div class="flex flex-col gap-1">
                    <span class="text-sm text-muted-foreground">
                        Banco
                    </span>
                    <Select v-model="filtroBanco">
                        <SelectTrigger class="h-10 w-full">
                            <SelectValue placeholder="Todos os bancos" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="null">
                                Todos os bancos
                            </SelectItem>
                            <SelectItem v-for="banco in bancosUnicos" :key="banco" :value="banco">
                                {{ banco }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <div class="flex flex-col gap-1">

                    <span class="text-sm text-muted-foreground">
                        Tipo de Conta
                    </span>
                    <Select v-model="filtroTipo">
                        <SelectTrigger class="h-10 w-full">
                            <SelectValue placeholder="Todos os tipos" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem :value="null">
                                Todos os tipos
                            </SelectItem>
                            <SelectItem value="corrente">
                                Conta Corrente
                            </SelectItem>
                            <SelectItem value="poupanca">
                                Conta Poupança
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </div>
            <!-- TABELA -->
            <div class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min">
                <Table v-if="contasFiltradas.length > 0">
                    <TableHeader>
                        <TableRow>
                            <TableHead>Banco</TableHead>
                            <TableHead>Agência</TableHead>
                            <TableHead>Nº Conta</TableHead>
                            <TableHead>Tipo</TableHead>
                            <TableHead>Saldo</TableHead>
                            <TableHead>Ações</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="conta in contasFiltradas" :key="conta.id_conta">
                            <TableCell>
                                {{ conta.banco_conta }}
                            </TableCell>
                            <TableCell>
                                {{ conta.agencia_conta }}
                            </TableCell>
                            <TableCell>
                                {{Helper.formatarConta( conta.numero_conta )}}
                            </TableCell>
                            <TableCell>
                                {{ conta.tipo_conta === 'corrente'
                                    ? 'Conta Corrente'
                                    : 'Conta Poupança' }}
                            </TableCell>
                            <TableCell>
                                {{ formatarSaldo(conta.saldo_conta) }}
                            </TableCell>
                            <TableCell>
                                <div class="flex gap-4">
                                    <AcoesTabelaConta :conta="conta" @editar="abrirModalEditar" />
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
                <div v-else class="flex h-full w-full flex-col items-center justify-center gap-4 py-20">
                    <Icon name="wallet" class="h-16 w-16 text-muted-foreground" />
                    <p class="text-muted-foreground">
                        Nenhuma conta encontrada.
                    </p>
                </div>
            </div>
        </div>
        <ModalConta v-model:open="modalOpen" :conta="contaSelecionada" />
    </AppLayout>
</template>