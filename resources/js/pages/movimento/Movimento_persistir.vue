    <script setup lang="ts">
    import { Form, Head, router, useForm, usePage } from '@inertiajs/vue3';
    import { onMounted, computed } from 'vue';
    import { toast } from 'vue-sonner';

    import Heading from '@/components/Heading.vue';
    import InputError from '@/components/InputError.vue';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Separator } from '@/components/ui/separator';
    import {
        Select,
        SelectContent,
        SelectGroup,
        SelectItem,
        SelectLabel,
        SelectTrigger,
        SelectValue,
    } from '@/components/ui/select';
    import AppLayout from '@/layouts/AppLayout.vue';
    import {
        Calendar,
        DollarSign,
        ArrowUpCircle,
        ArrowDownCircle,
        Building2,
        Wallet,
        Tags,
        FileText
    } from 'lucide-vue-next';
    import movimentoRoutes from '@/routes/movimento';

    type Movimento = Record<string, any>;

    const page = usePage();
    const props = page.props as unknown as {
        idmovimento?: number | null;
        movimento?: Movimento | null;
        contas?: Record<string, any>[];
        empresas?: Record<string, any>[];
        categorias?: Record<string, any>[];
        valor_movimento?: Record<number, any>[];
    };

    const movimento = props.movimento;
    const id_movimento = props.idmovimento;

    // ===== TEXTOS DINÂMICOS =====
    const isEditing = computed(() => id_movimento !== null && id_movimento !== undefined);
    const pageTitle = computed(() => isEditing.value ? 'Editar Movimento' : 'Novo Movimento');
    const pageDescription = computed(() =>
        isEditing.value ? 'Edite as informações do movimento financeiro' : 'Registre um novo movimento financeiro'
    );
    const botaoTexto = computed(() => isEditing.value ? 'Atualizar Movimento' : 'Salvar Movimento');

    onMounted(() => {
        if (props.idmovimento != null && !movimento) {
            router.visit(movimentoRoutes.lista().url);
        }
    });

  const form = useForm({
    id_movimento: id_movimento ?? null,
    tipo_movimento: String(movimento?.tipo_movimento ?? '1'), // garante string
    data_movimento: movimento?.data_movimento ?? '',
    valor_movimento: movimento?.valor_movimento ?? '',
    obs_movimento: movimento?.obs_movimento ?? '',
    id_conta: movimento?.id_conta ?? '',
    id_empresa: movimento?.id_empresa ?? '',
    id_categoria: movimento?.id_categoria ?? '',
});

    // ===== OPÇÕES PARA OS SELECTS =====
    const contasOptions = props.contas?.map((conta) => ({
        id: conta.id_conta,
        label: `${conta.banco_conta} - Ag. ${conta.agencia_conta} - CC ${conta.numero_conta}`,
        saldo: conta.saldo_conta,
    }));

    const empresasOptions = props.empresas?.map((empresa) => ({
        id: empresa.id_empresa,
        label: empresa.nome_empresa,
    }));

    const categoriasOptions = props.categorias?.map((categoria) => ({
        id: categoria.id_categoria,
        label: categoria.nome_categoria,
    }));

    function enviar() {
        if (isEditing.value) {
            if (!id_movimento) return;

            form.put(movimentoRoutes.update(id_movimento).url, {
                onSuccess: () => {
                    toast.success('Movimento atualizado com sucesso!');
                },
                onError: (errors) => {
                    toast.error('Erro ao atualizar movimento.');
                    console.error(errors);
                },
            });
        } else {
            form.post(movimentoRoutes.create().url, {
                onSuccess: () => {
                    toast.success('Movimento criado com sucesso!');
                },
                onError: (errors) => {
                    toast.error('Erro ao criar movimento.');
                    console.error(errors);
                },
            });
        }
    }
</script>

    <template>

        <Head :title="pageTitle" />

        <AppLayout>
            <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <Heading :title="pageTitle" :description="pageDescription" />

                <div class="md:grid-cols-4 grid-cols-1">
                    <div
                        class="relative min-h-screen flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border">

                        <!-- Loading -->
                        <div v-if="isEditing && !movimento" class="flex justify-center items-center py-20">
                            <div class="loader"></div>
                            <p class="ml-3">Carregando dados do movimento...</p>
                        </div>

                        <Form v-else @submit.prevent="enviar">
                            <!-- TIPO E DATA -->
                            <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Tipo -->
                                <div class="grid gap-2">
                                    <Label for="tipo">Tipo de Movimento</Label>
                                    <div class="relative">
                             
                                        <Select v-model="form.tipo_movimento">
                                            <SelectTrigger id="tipo" class="pl-10">
                                                <SelectValue placeholder="Selecione o tipo" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem value="1">
                                                        <div class="flex items-center gap-2">
                                                            <ArrowUpCircle class="h-4 w-4 text-green-600" />
                                                            Entrada
                                                        </div>
                                                    </SelectItem>
                                                    <SelectItem value="2">
                                                        <div class="flex items-center gap-2">
                                                            <ArrowDownCircle class="h-4 w-4 text-red-600" />
                                                            Saída
                                                        </div>
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <ArrowUpCircle v-if="form.tipo_movimento === '1'"
                                            class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-green-600" />
                                        <ArrowDownCircle v-else-if="form.tipo_movimento === '2'"
                                            class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-red-600" />
                                        <ArrowUpCircle v-else
                                            class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    </div>
                                    <InputError :message="form.errors.tipo_movimento" />
                                </div>

                                <!-- Data -->
                                <div class="grid gap-2">
                                    <Label for="data">Data do Movimento</Label>
                                    <div class="relative">
                                        <Input id="data" v-model="form.data_movimento" type="date" class="pl-5" />

                                    </div>
                                    <InputError :message="form.errors.data_movimento" />
                                </div>
                            </div>

                            <!-- VALOR -->
                            <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-1">
                                <div class="grid gap-2">
                                    <Label for="valor">Valor (R$)</Label>
                                    <div class="relative">
                                        <Input id="valor" v-model="form.valor_movimento" type="text" placeholder="0,00"
                                            v-maska="'#.##0,00'" class="pl-10" />
                                        <DollarSign
                                            class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    </div>
                                    <InputError :message="form.errors.valor_movimento" />
                                </div>
                            </div>

                            <Separator class="my-4" />

                            <!-- VINCULAÇÕES -->
                            <Heading title="Vinculações" class="mb-4" />

                            <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-3">

                                <!-- Conta -->
                                <div class="grid gap-2">
                                    <Label for="conta">Conta</Label>
                                    <div class="relative">
                                        <Select v-model="form.id_conta">
                                            <SelectTrigger id="conta" class="pl-10">
                                                <SelectValue placeholder="Selecione a conta" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem v-for="conta in contasOptions" :key="conta.id"
                                                        :value="conta.id">
                                                        {{ conta.label }}
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <Wallet
                                            class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    </div>
                                    <InputError :message="form.errors.id_conta" />
                                </div>

                                <!-- Empresa -->
                                <div class="grid gap-2">
                                    <Label for="empresa">Empresa</Label>
                                    <div class="relative">
                                        <Select v-model="form.id_empresa">
                                            <SelectTrigger id="empresa" class="pl-10">
                                                <SelectValue placeholder="Selecione a empresa" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem v-for="empresa in empresasOptions" :key="empresa.id"
                                                        :value="empresa.id">
                                                        {{ empresa.label }}
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <Building2
                                            class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    </div>
                                    <InputError :message="form.errors.id_empresa" />
                                </div>

                                <!-- Categoria -->
                                <div class="grid gap-2">
                                    <Label for="categoria">Categoria</Label>
                                    <div class="relative">
                                        <Select v-model="form.id_categoria">
                                            <SelectTrigger id="categoria" class="pl-10">
                                                <SelectValue placeholder="Selecione a categoria" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem v-for="cat in categoriasOptions" :key="cat.id"
                                                        :value="cat.id">
                                                        {{ cat.label }}
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <Tags
                                            class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    </div>
                                    <InputError :message="form.errors.id_categoria" />
                                </div>

                            </div>

                            <!-- Observação -->
                            <div class="mb-4 grid grid-cols-1 gap-6 md:grid-cols-1">
                                <div class="grid gap-2">
                                    <Label for="obs">Observação</Label>
                                    <div class="relative">
                                        <Input id="obs" v-model="form.obs_movimento" type="text"
                                            placeholder="Observação (opcional)" class="pl-10" />
                                        <FileText
                                            class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground" />
                                    </div>
                                    <InputError :message="form.errors.obs_movimento" />
                                </div>
                            </div>

                            <!-- Botões -->
                            <div class="mt-6 flex justify-end gap-4">
                                <Button type="button" variant="outline"
                                    @click="router.get(movimentoRoutes.lista().url)">
                                    Cancelar
                                </Button>
                                <Button type="submit" class="bg-yellow-400 text-black hover:bg-yellow-500"
                                    :disabled="form.processing">
                                    {{ form.processing ? 'Salvando...' : botaoTexto }}
                                </Button>
                            </div>
                        </Form>
                    </div>
                </div>
            </div>
        </AppLayout>
    </template>