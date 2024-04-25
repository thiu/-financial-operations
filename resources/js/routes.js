export default [
    {
        roles: [
            'show-credit-analysis'
        ],
        title: 'Documentos',
        icon: 'work',
        subtitles: [
            {
                roles: ['show-credit-analysis'],
                icon: 'find_in_page',
                name: 'Análise de Crédito',
                route: 'documents.credit-analysis.index'
            },
        ],
    },
    {
        roles: [
            'show-clients', 'manage-clients',
            'show-departments', 'manage-departments',
            'show-companies', 'manage-companies',
            'show-users', 'manage-users',
            
        ],
        title: 'Cadastros',
        icon: 'category',
        subtitles: [
            {
                roles: ['show-clients', 'manage-clients'],
                icon: 'business',
                name: 'Clientes',
                route: 'clients.index'
            },
            // {
            //     roles: ['show-departments', 'manage-departments'],
            //     icon: 'dataset',
            //     name: 'Departamentos',
            //     route: 'departments.index'
            // },
            // {
            //     roles: ['show-companies', 'manage-companies'],
            //     icon: 'apartment',
            //     name: 'Empresas',
            //     route: 'companies.index'
            // },
            {
                roles: ['show-users', 'manage-users'],
                icon: 'manage_accounts',
                name: 'Usuários',
                route: 'users.index'
            }
        ],
    },
]
