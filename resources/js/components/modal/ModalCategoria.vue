<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { toast } from 'vue-sonner';
import { watch, computed } from 'vue';
import categoriaRoutes from '@/routes/categoria'

const props = defineProps<{
    open: boolean;
    categoria?: Record<string, any> | null;
}>();

const emit = defineEmits(['update:open', 'saved']);

const isEditing = computed(() => props.categoria !== null && props.categoria !== undefined);

const form = useForm({
    id_categoria: null,
    nome_categoria: '',
});

watch(() => props.categoria, (novaCategoria) => {
    if (novaCategoria) {
        form.id_categoria = novaCategoria.id_categoria;
        form.nome_categoria = novaCategoria.nome_categoria;
    } else {
        form.reset();
        form.clearErrors();
    }
}, { immediate: true });

watch(() => props.open, (novaAbertura) => {
    if (novaAbertura && !props.categoria) {
        form.reset();
        form.clearErrors();
    }
});

function fecharModal() {
    emit('update:open', false);
}

function salvar() {

    if (form.id_categoria) {

        form.put(categoriaRoutes.update(form.id_categoria).url, {
            preserveScroll: true,
            onSuccess: () => {
                toast.success('Categoria atualizada com sucesso!')
                fecharModal()
                emit('saved')
            },
            onError: () => {
                toast.error('Erro ao atualizar categoria')
            },
        })

        return
    }

    form.post(categoriaRoutes.create().url, {
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Categoria criada com sucesso!')
            fecharModal()
            emit('saved')
        },
        onError: () => {
            toast.error('Erro ao criar categoria')
        },
    })
}
</script>
<template>
    <Dialog :open="open" @update:open="fecharModal">
        <DialogContent class="sm:max-w-[500px]">
            <DialogHeader>
                <DialogTitle>{{ isEditing ? 'Editar Categoria' : 'Nova Categoria' }}</DialogTitle>
                <DialogDescription>
                    {{ isEditing ? 'Altere o nome da categoria' : 'Preencha o nome da nova categoria' }}
                </DialogDescription>
            </DialogHeader>

            <form @submit.prevent="salvar" class="space-y-4 py-4">
                <div class="grid gap-2">
                    <Label for="nome_categoria">Nome da Categoria <span class="text-red-500">*</span></Label>
                    <Input 
                        id="nome_categoria" 
                        v-model="form.nome_categoria" 
                        placeholder="Ex: Alimentação, Transporte, Lazer..." 
                    />
                    <span v-if="form.errors.nome_categoria" class="text-sm text-red-500">{{ form.errors.nome_categoria }}</span>
                </div>

                <DialogFooter class="mt-6">
                    <DialogClose as-child>
                        <Button type="button" variant="outline">Cancelar</Button>
                    </DialogClose>
                    <Button 
                        type="submit" 
                        class="bg-yellow-400 text-black hover:bg-yellow-500"
                        :disabled="form.processing"
                    >
                        {{ isEditing ? 'Atualizar' : 'Salvar' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>