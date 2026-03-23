<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import Icon from '@/components/Icon.vue';
import AcoesTabelaEmpresa from '@/components/botoes/AcoesTabelaEmpresa.vue';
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
import empresa from '@/routes/empresa';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

type Empresa = Record<string, any>;
const page = usePage();
const empresasList = computed<Empresa[]>(() => {
    return page.props.empresas ?? [];
});

function formatarTelefone(telefone: string) {
    if (!telefone) return ''

    const numeros = telefone.replace(/\D/g, '')

    if (numeros.length === 10) {
        return numeros.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3')
    }

    if (numeros.length === 11) {
        return numeros.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3')
    }

    return telefone
}

</script>

<template>
    <Head title="Empresas" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Heading title="Empresas" description="Lista de empresas" />

            <div class="md:grid-cols-4 grid-cols-1">
                <Link :href="empresa.persistir()">
                    <Button class="bg-yellow-400 text-black hover:bg-yellow-500">
                        <Icon name="plus" />
                        Cadastrar Empresa
                    </Button>
                </Link>
            </div>

            <div class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border">
                <Table v-if="empresasList.length > 0">
                    <TableHeader>
                        <TableRow>
                            <TableHead>Nome da Empresa</TableHead>
                            <TableHead>CNPJ</TableHead>  <!-- ← TROCADO -->
                            <TableHead>Telefone</TableHead>
                            <TableHead>Ações</TableHead>
                        </TableRow>
                    </TableHeader>

                    <TableBody>
                        <TableRow v-for="empresa in empresasList" :key="empresa.id_empresa">
                            <TableCell>{{ empresa.nome_empresa }}</TableCell>
                            <TableCell>{{ empresa.cnpj_formatado }}</TableCell>  <!-- ← CNPJ AQUI -->
                            <TableCell>{{ formatarTelefone(empresa.telefone_empresa) }}</TableCell>

                            <TableCell>
                                <div class="flex gap-4">
                                    <div class="flex gap-4">
                                        <AcoesTabelaEmpresa :empresa="empresa" />
                                    </div>
                                </div>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <div v-else class="flex h-full w-full flex-col items-center justify-center gap-4 py-20">
                    <Icon name="building" class="h-16 w-16 text-muted-foreground" />
                    <p class="text-center text-muted-foreground">
                        Nenhuma empresa encontrada.
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>