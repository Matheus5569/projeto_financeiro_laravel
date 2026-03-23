<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Pencil, Trash2 } from 'lucide-vue-next';
import { toast } from 'vue-sonner';
import empresaRoutes from '@/routes/empresa';

const props = defineProps<{
    empresa: Record<string, any>;
}>();
const empresa = props.empresa;

const page = usePage() as any;

function removerEmpresa() {
    router.delete(empresaRoutes.remove(empresa.id_empresa), {
        onSuccess: () => {

            if (page.props.flash?.error) {
                toast.error(page.props.flash.error)
                return
            }

            if (page.props.flash?.success) {
                toast.success(page.props.flash.success)
                return
            }

        },
        onError: () => {
            toast.error('Erro ao remover empresa');
        },
    });
}
</script>

<template>
    <div class="flex gap-2">
        <!-- Botão Editar -->
        <Link :href="empresaRoutes.persistir(empresa.id_empresa)">
            <Button class="bg-yellow-400 hover:bg-yellow-400/90">
                <Pencil class="h-4 w-4" />
                Editar Empresa
            </Button>
        </Link>

        <!-- Botão Remover com Dialog -->
        <Dialog>
            <DialogTrigger>
                <Button class="bg-red-700 hover:bg-red-700/90 flex items-center gap-2">
                    <Trash2 class="h-4 w-4" />
                    Remover
                </Button>
            </DialogTrigger>

            <DialogContent>
                <span>
                    Tem certeza que deseja remover a empresa:
                    <br />
                    <strong>{{ empresa.nome_empresa }}</strong>
                </span>

                <div class="flex justify-end gap-2">
                    <Button @click.prevent="removerEmpresa"
                        class="bg-red-700 text-white hover:bg-red-700/90 flex items-center gap-2">
                        <Trash2 class="h-4 w-4" />
                        Remover Empresa
                    </Button>

                    <DialogClose>
                        <Button variant="outline">Cancelar</Button>
                    </DialogClose>
                </div>
            </DialogContent>
        </Dialog>
    </div>
</template>

<style scoped></style>