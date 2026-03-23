<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    BookOpen,
    Folder,
    Wallet,
    Tags,
    Building2,
    ArrowRightLeft,
    LayoutDashboard
} from 'lucide-vue-next';

import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';

import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

import { dashboard } from '@/routes';
import { type NavItem } from '@/types';
import AppLogo from './AppLogo.vue';

import conta from '@/routes/conta';
import categoria from '@/routes/categoria';
import empresa from '@/routes/empresa';
import movimento from '@/routes/movimento';

const mainNavItems: NavItem[] = [
    {
        title: 'Performance Financeira',
        href: dashboard(),
        icon: LayoutDashboard,
    },
    {
        title: 'Conta',
        href: conta.lista(),
        icon: Wallet,
    },
    {
        title: 'Categoria',
        href: categoria.lista(),
        icon: Tags,
    },
    {
        title: 'Empresa',
        href: empresa.lista(),
        icon: Building2,
    },
    {
        title: 'Movimento',
        href: movimento.lista(),
        icon: ArrowRightLeft,
    },
];


</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link>
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
