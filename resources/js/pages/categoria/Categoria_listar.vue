<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import AcoesTabelaCategoria from '@/components/botoes/AcoesTabelaCategoria.vue';
import { Button } from '@/components/ui/button';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ModalCategoria from '@/components/modal/ModalCategoria.vue';
import { Plus, Tag } from 'lucide-vue-next';

type Categoria = Record<string, any>;
const page = usePage();

const categoriasList = computed<Categoria[]>(() => {
    return page.props.categorias ?? [];
});

// Modal
const modalOpen = ref(false);
const categoriaSelecionada = ref<Categoria | null>(null);

function abrirModalCriar() {
    categoriaSelecionada.value = null;
    modalOpen.value = true;
}

function abrirModalEditar(categoria: Categoria) {
    categoriaSelecionada.value = categoria;
    modalOpen.value = true;
}

function recarregarLista() {
    router.reload({ only: ['categorias'] })
}
</script>

<template>

    <Head title="Categorias" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Heading title="Categorias" description="Lista de categorias cadastradas no sistema" />

            <!-- Botão Nova Categoria -->
            <div class="md:grid-cols-4 grid-cols-1">
                <Button @click="abrirModalCriar" class="bg-yellow-400 text-black hover:bg-yellow-500">
                    <Plus class="h-4 w-4" />
                    Nova Categoria
                </Button>
            </div>

            <!-- Tabela -->
            <div
                class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border">
                <Table v-if="categoriasList.length">
                    <TableHeader>
                        <TableRow>
                            <TableHead>Nome da Categoria</TableHead>
                            <TableHead>Ações</TableHead>
                        </TableRow>
                    </TableHeader>

                    <TableBody>
                        <TableRow v-for="categoria in categoriasList" :key="categoria.id_categoria">
                            <TableCell>{{ categoria.nome_categoria }}</TableCell>
                            <TableCell>
                                <AcoesTabelaCategoria :categoria="categoria" @editar="abrirModalEditar" />
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <div v-else class="flex h-full w-full flex-col items-center justify-center gap-4 py-20">
                    <Tag class="h-16 w-16 text-muted-foreground" />
                    <p class="text-center text-muted-foreground">
                        Nenhuma categoria encontrada.
                    </p>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <ModalCategoria v-model:open="modalOpen" :categoria="categoriaSelecionada" @saved="recarregarLista" />
    </AppLayout>
</template>