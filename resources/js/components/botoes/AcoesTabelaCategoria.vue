<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogTrigger,
} from '@/components/ui/dialog';
import { toast } from 'vue-sonner';
import { Pencil, Trash } from 'lucide-vue-next';

const props = defineProps<{
    categoria: Record<string, any>;
}>();

const emit = defineEmits(['editar']);

const page = usePage() as any;

function editarCategoria() {
    emit('editar', props.categoria);
}

function removerCategoria() {
    router.delete(`/categoria/remove/${props.categoria.id_categoria}`, {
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
            toast.error('Erro ao remover categoria');
        },
    });
}
</script>

<template>
    <div class="flex gap-2">
        <!-- Botão Editar -->
        <Button @click="editarCategoria" class="bg-yellow-400 hover:bg-yellow-400/90 flex items-center gap-2">
            <Pencil class="h-4 w-4" />
            Editar
        </Button>

        <!-- Botão Remover com Dialog -->
        <Dialog>
            <DialogTrigger>
                <Button class="bg-red-700 hover:bg-red-700/90">
                    <Trash class="h-4 w-4" />
                    Remover
                </Button>
            </DialogTrigger>

            <DialogContent>
                <span>
                    Tem certeza que deseja remover a categoria:
                    <br />
                    <strong>{{ categoria.nome_categoria }}</strong>
                </span>

                <div class="flex justify-end gap-2">
                    <Button @click.prevent="removerCategoria" class="bg-red-700 text-white hover:bg-red-700/90">
                        Remover Categoria
                    </Button>

                    <DialogClose>
                        <Button variant="outline">Cancelar</Button>
                    </DialogClose>
                </div>
            </DialogContent>
        </Dialog>
    </div>
</template>