<script setup lang="ts">
import { Form, Head, router, useForm, usePage } from '@inertiajs/vue3';
import { onMounted, computed } from 'vue';

import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import AppLayout from '@/layouts/AppLayout.vue';
import { toast } from 'vue-sonner';
import { vMaska } from "maska/vue";
import { Phone, MapPin, Building2, Home, FileText } from 'lucide-vue-next';  // ← NOVO ÍCONE
import empresaRoutes from '@/routes/empresa'

const page = usePage();
const props = page.props as unknown as {
    id_empresa?: number | null;
    empresa?: Record<string, any>;
};

const empresa = props.empresa;
const id_empresa = empresa?.id_empresa ?? null;

// ===== TEXTOS DINÂMICOS =====
const isEditing = computed(() => id_empresa !== null && id_empresa !== undefined);
const pageTitle = computed(() => isEditing.value ? 'Editar Empresa' : 'Nova Empresa');
const pageDescription = computed(() =>
    isEditing.value ? 'Edite as informações da empresa' : 'Preencha os dados para cadastrar uma nova empresa'
);
const botaoTexto = computed(() => isEditing.value ? 'Atualizar Empresa' : 'Criar Empresa');

onMounted(() => {
    if (props.id_empresa != null && !empresa) {
        router.visit(empresaRoutes.lista());
    }
});

const form = useForm({
    id_empresa: empresa?.id_empresa ?? null,
    nome_empresa: empresa?.nome_empresa ?? '',
    cnpj: empresa?.cnpj ?? '',  // ← NOVO CAMPO
    telefone_empresa: empresa?.telefone_empresa ?? '',
    cep: empresa?.cep ?? '',
    rua: empresa?.rua ?? '',
    numero: empresa?.numero ?? '',
    complemento: empresa?.complemento ?? '',
    bairro: empresa?.bairro ?? '',
    cidade: empresa?.cidade ?? '',
    estado: empresa?.estado ?? '',
});

function mascaraTelefone(e: any) {
    let valor = e.target.value;
    valor = valor.replace(/\D/g, '');

    if (valor.length <= 10) {
        valor = valor.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
    } else {
        valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    }

    form.telefone_empresa = valor;
}

function viaCepLookup(cep: string) {
    cep = cep.replace(/\D/g, '');
    if (cep.length !== 8) return;

    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then((response) => response.json())
        .then((data) => {
            form.rua = data.logradouro || '';
            form.bairro = data.bairro || '';
            form.cidade = data.localidade || '';
            form.estado = data.uf || '';
        })
        .catch((error) => {
            console.error('Erro ao buscar CEP:', error);
        });
}

function enviar() {
    if (form.id_empresa) {
        form.put(empresaRoutes.update(form.id_empresa).url, {
            onSuccess: () => {
                toast.success('Empresa atualizada');
            }
        });
        return;
    }

    form.post(empresaRoutes.create().url, {
        onSuccess: () => {
            toast.success('Empresa criada');
        }
    });
}
</script>

<template>
    <Head :title="pageTitle" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Heading :title="pageTitle" :description="pageDescription" />

            <div class="md:grid-cols-4 grid-cols-1">
                <div class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border">

                    <!-- Loading -->
                    <div v-if="isEditing && !empresa" class="flex justify-center items-center py-20">
                        <div class="loader"></div>
                        <p class="ml-3">Carregando dados da empresa...</p>
                    </div>

                    <Form v-else @submit.prevent="enviar">
                        <Heading title="Informações da Empresa" />

                        <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Nome da Empresa -->
                            <div class="grid gap-2">
                                <Label for="nome_empresa">Nome da Empresa</Label>
                                <div class="relative">
                                    <Input v-model="form.nome_empresa" id="nome_empresa" type="text" autofocus
                                        :tabindex="1" placeholder="Nome da empresa" class="pl-10" />
                                    <Building2 class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </div>
                                <InputError :message="form.errors.nome_empresa" />
                            </div>

                            <!-- Telefone -->
                            <div class="grid gap-2">
                                <Label for="telefone_empresa">Telefone</Label>
                                <div class="relative">
                                    <Input id="telefone_empresa" :value="form.telefone_empresa" @input="mascaraTelefone"
                                        :tabindex="2" placeholder="(00) 00000-0000" class="pl-10"
                                        v-maska="'(##) #####-####'" />
                                    <Phone class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </div>
                                <InputError :message="form.errors.telefone_empresa" />
                            </div>

                            <!-- ✅ CNPJ - NOVO CAMPO -->
                            <div class="grid gap-2">
                                <Label for="cnpj">CNPJ</Label>
                                <div class="relative">
                                    <Input 
                                        id="cnpj"
                                        v-model="form.cnpj"
                                        v-maska="'##.###.###/####-##'"
                                        placeholder="00.000.000/0000-00"
                                        class="pl-10"
                                    />
                                    <FileText class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </div>
                                <InputError :message="form.errors.cnpj" />
                            </div>
                        </div>

                        <Separator />

                        <Heading title="Endereço" class="mt-4" />

                        <!-- CEP -->
                        <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div class="grid gap-2">
                                <Label for="cep">CEP</Label>
                                <div class="relative">
                                    <Input @blur="viaCepLookup(form.cep)" v-model="form.cep" id="cep" type="text"
                                        :tabindex="3" placeholder="00000-000" class="pl-10" v-maska="'#####-###'" />
                                    <Home class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                </div>
                                <InputError :message="form.errors.cep" />
                            </div>
                        </div>

                        <!-- Rua e Número -->
                        <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="rua">Rua</Label>
                                <Input v-model="form.rua" id="rua" type="text" :tabindex="4" placeholder="Nome da rua" />
                                <InputError :message="form.errors.rua" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="numero">Número</Label>
                                <Input v-model="form.numero" id="numero" type="text" :tabindex="5" placeholder="Número" />
                                <InputError :message="form.errors.numero" />
                            </div>
                        </div>

                        <!-- Complemento e Bairro -->
                        <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="complemento">Complemento</Label>
                                <Input v-model="form.complemento" id="complemento" type="text" :tabindex="6"
                                    placeholder="Apto, Sala, etc" />
                                <InputError :message="form.errors.complemento" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="bairro">Bairro</Label>
                                <Input v-model="form.bairro" id="bairro" type="text" :tabindex="7" placeholder="Bairro" />
                                <InputError :message="form.errors.bairro" />
                            </div>
                        </div>

                        <!-- Cidade e Estado -->
                        <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="grid gap-2">
                                <Label for="cidade">Cidade</Label>
                                <Input v-model="form.cidade" id="cidade" type="text" :tabindex="8" placeholder="Cidade" />
                                <InputError :message="form.errors.cidade" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="estado">Estado</Label>
                                <Input v-model="form.estado" id="estado" type="text" :tabindex="9" placeholder="UF"
                                    maxlength="2" />
                                <InputError :message="form.errors.estado" />
                            </div>
                        </div>

                        <!-- Botão de submit -->
                        <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-5">
                            <Button type="submit" class="bg-yellow-400 text-black hover:bg-yellow-500" tabindex="10"
                                :disabled="form.processing">
                                {{ botaoTexto }}
                            </Button>
                        </div>
                    </Form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped></style>