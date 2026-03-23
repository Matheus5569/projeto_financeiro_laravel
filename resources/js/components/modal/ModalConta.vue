<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'
import { Button } from '@/components/ui/button'
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'
import { toast } from 'vue-sonner'
import { watch, computed } from 'vue'
import contaRoutes from '@/routes/conta'
import { Helper } from '@/Utils/Helper'
import { vMaska } from 'maska/vue'
const props = defineProps<{
    open: boolean
    conta?: Record<string, any> | null
}>()

const emit = defineEmits(['update:open', 'saved'])

const isEditing = computed(() => !!props.conta)

const form = useForm({
    id_conta: null,
    banco_conta: '',
    agencia_conta: '',
    numero_conta: '',
    tipo_conta: 'corrente',
    saldo_conta: '' as string
})

function limparSaldo(valor: any) {

    if (!valor) return 0

    const numero = valor
        .toString()
        .replace(/[^\d,]/g, '')
        .replace(/\./g, '')
        .replace(',', '.')

    return parseFloat(numero) || 0
}

watch(() => props.conta, (novaConta) => {

    if (novaConta) {

        form.id_conta = novaConta.id_conta
        form.banco_conta = novaConta.banco_conta
        form.agencia_conta = novaConta.agencia_conta
        form.numero_conta = novaConta.numero_conta
        form.tipo_conta = novaConta.tipo_conta

        form.saldo_conta =
            Helper.formatarValorMonetarioPtBr(novaConta.saldo_conta) ?? ''

    } else {

        form.reset()
        form.clearErrors()

    }

}, { immediate: true })

function fecharModal() {
    emit('update:open', false)
}

function salvar() {

    if (form.processing) return

    form.saldo_conta = limparSaldo(form.saldo_conta).toString()

    if (form.id_conta) {
        form.put(contaRoutes.update(form.id_conta).url, {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                toast.success('Conta atualizada com sucesso!')
                fecharModal()
                emit('saved')
            },
            onError: () => {
                toast.error('Erro ao atualizar conta')
            }
        })

        return
    }

    form.post(contaRoutes.create().url, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            toast.success('Conta criada com sucesso!')
            fecharModal()
            emit('saved')
        },
        onError: () => {
            toast.error('Erro ao criar conta')
        }
    })
}
</script>

<template>

    <Dialog :open="open" @update:open="fecharModal">

        <DialogContent class="sm:max-w-[500px]">

            <DialogHeader>

                <DialogTitle>
                    {{ isEditing ? 'Editar Conta' : 'Nova Conta' }}
                </DialogTitle>

                <DialogDescription>
                    {{ isEditing ? 'Altere os dados da conta bancária' : 'Preencha os dados para criar uma nova conta bancária' }}
                </DialogDescription>

            </DialogHeader>

            <form @submit.prevent="salvar" class="space-y-4 py-4">
                <!-- BANCO -->
                <div class="grid gap-2">
                    <Label for="banco">
                        Banco <span class="text-red-500">*</span>
                    </Label>
                    <Select v-model="form.banco_conta">
                        <SelectTrigger id="banco">
                            <SelectValue placeholder="Selecione o banco" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="Banco do Brasil">Banco do Brasil</SelectItem>
                            <SelectItem value="Itaú">Itaú</SelectItem>
                            <SelectItem value="Caixa">Caixa</SelectItem>
                            <SelectItem value="Bradesco">Bradesco</SelectItem>
                            <SelectItem value="Santander">Santander</SelectItem>
                            <SelectItem value="Nubank">Nubank</SelectItem>
                            <SelectItem value="Inter">Inter</SelectItem>
                            <SelectItem value="C6 Bank">C6 Bank</SelectItem>
                        </SelectContent>
                    </Select>
                    <span v-if="form.errors.banco_conta" class="text-sm text-red-500">
                        {{ form.errors.banco_conta }}
                    </span>
                </div>
                <!-- AGENCIA + CONTA -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="grid gap-2">
                        <Label for="agencia">
                            Agência <span class="text-red-500">*</span>
                        </Label>
                        <Input id="agencia" v-maska="'####'" v-model="form.agencia_conta"  placeholder="0000" />
                        <span v-if="form.errors.agencia_conta" class="text-sm text-red-500">
                            {{ form.errors.agencia_conta }}
                        </span>
                    </div>
                    <div class="grid gap-2">
                        <Label for="numero_conta">
                            Nº da Conta <span class="text-red-500">*</span>
                        </Label>
                        <Input id="numero_conta" v-model="form.numero_conta" v-maska="'#####-#'"
                            placeholder="000000-0" />
                        <span v-if="form.errors.numero_conta" class="text-sm text-red-500">
                            {{ form.errors.numero_conta }}
                        </span>
                    </div>
                </div>
                <!-- TIPO -->
                <div class="grid gap-2">
                    <Label for="tipo_conta">
                        Tipo de Conta <span class="text-red-500">*</span>
                    </Label>
                    <Select v-model="form.tipo_conta">
                        <SelectTrigger id="tipo_conta">
                            <SelectValue placeholder="Selecione o tipo" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="corrente">
                                Conta Corrente
                            </SelectItem>
                            <SelectItem value="poupanca">
                                Conta Poupança
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>
                <!-- SALDO -->
                <div class="grid gap-2">
                    <Label for="saldo">
                        Saldo Inicial (R$)
                    </Label>
                    <div class="relative">
                        <Input id="saldo" v-model="form.saldo_conta" type="text" placeholder="0,00" class="h-12" />
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-muted-foreground">
                            R$
                        </span>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        Deixe 0 se não quiser informar saldo inicial
                    </p>
                </div>
                <DialogFooter class="mt-6">
                    <DialogClose as-child>
                        <Button type="button" variant="outline">
                            Cancelar
                        </Button>
                    </DialogClose>
                    <Button type="submit" class="bg-yellow-400 text-black hover:bg-yellow-500"
                        :disabled="form.processing">
                        {{ isEditing ? 'Atualizar' : 'Salvar' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>