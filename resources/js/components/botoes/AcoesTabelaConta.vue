<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';  // Removeu o Link
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogTrigger,
} from '@/components/ui/dialog';
import { toast } from 'vue-sonner';
import { Pencil, Trash2, Trash2Icon } from 'lucide-vue-next';

const props = defineProps<{
    conta: Record<string, any>;
}>();

const emit = defineEmits(['editar']);  // ← CRIA O EVENTO

const conta = props.conta;

const page = usePage() as any;

function editarConta() {
    emit('editar', props.conta);  // ← EMITE O EVENTO COM A CONTA
}

function removerConta() {
    router.delete(`/conta/remove/${props.conta.id_conta}`, {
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
            toast.error('Erro ao remover conta');
        },
    });
}
</script>

<template>
    <div class="flex gap-2">
        <!-- Botão Editar - AGORA USA @click -->
        <Button @click="editarConta" class="bg-yellow-400 hover:bg-yellow-400/90 flex items-center gap-2">
            <Pencil class="h-4 w-4" />
            Editar Conta
        </Button>

        <!-- Botão Remover com Dialog (igual) -->
        <Dialog>
            <DialogTrigger>
                <Button class="bg-red-700 hover:bg-red-700/90">
                    <Trash2 class="h-4 w-4" />
                    Remover
                </Button>
            </DialogTrigger>

            <DialogContent>
                <span>
                    Tem certeza que deseja remover a conta:
                    <br />
                    <strong>{{ conta.banco_conta }} - Ag: {{ conta.agencia_conta }} | Conta: {{ conta.numero_conta
                    }}</strong>
                    <br />
                    <span class="text-sm text-muted-foreground">
                        Saldo: {{ new Intl.NumberFormat('pt-BR', {
                            style: 'currency', currency: 'BRL'
                        }).format(conta.saldo_conta) }}
                    </span>
                </span>

                <div class="flex justify-end gap-2">
                    <Button @click.prevent="removerConta" class="bg-red-700 text-white hover:bg-red-700/90">
                        Remover Conta
                    </Button>

                    <DialogClose>
                        <Button variant="outline">Cancelar</Button>
                    </DialogClose>
                </div>
            </DialogContent>
        </Dialog>
    </div>
</template>