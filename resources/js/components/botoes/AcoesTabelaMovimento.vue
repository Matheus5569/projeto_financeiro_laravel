<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Pencil, Trash2 } from 'lucide-vue-next';
import movimentoRoutes from '@/routes/movimento';  // ← RENOMEADO

const props = defineProps<{
    movimento: Record<string, any>;
}>();

function removerMovimento(id_movimento: number) {
    router.delete(movimentoRoutes.remove(id_movimento).url, {
        onSuccess: () => {
            toast.success('Movimento removido com sucesso!');
        },
        onError: (errors) => {
            toast.error('Erro ao remover o movimento.');
            console.error(errors);
        },
    });
}
</script>

<template>
    <div class="flex gap-2">
        <!-- Editar -->
        <Link :href="movimentoRoutes.persistir(movimento.id_movimento).url">
            <Button class="bg-yellow-400 hover:bg-yellow-400/90 flex items-center gap-1">
                <Pencil class="h-4 w-4" />
                Editar
            </Button>
        </Link>

        <!-- Remover -->
        <Dialog>
            <DialogTrigger>
                <Button class="bg-red-700 hover:bg-red-700/90 flex items-center gap-1">
                    <Trash2 class="h-4 w-4" />
                    Remover
                </Button>
            </DialogTrigger>
            <DialogContent>
                <span>
                    Tem certeza que deseja remover este movimento?
                    <br />
                    <strong>{{ movimento.empresa?.nome_empresa }} - R$ {{ movimento.valor_movimento }}</strong>
                </span>
                <div class="flex justify-end gap-2 mt-4">
                    <Button @click.prevent="removerMovimento(movimento.id_movimento)" 
                        class="bg-red-700 text-white hover:bg-red-700/90">
                        Confirmar
                    </Button>
                    <DialogClose>
                        <Button variant="outline">Cancelar</Button>
                    </DialogClose>
                </div>
            </DialogContent>
        </Dialog>
    </div>
</template>