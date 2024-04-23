export default [
    // {
    //     roles: [
    //         'show-client-contracts', 'manage-client-contracts'
    //     ],
    //     title: 'Contratos',
    //     icon: 'handshake',
    //     subtitles: [
    //         {
    //             roles: ['show-client-contracts', 'manage-client-contracts'],
    //             icon: 'work',
    //             name: 'Clientes',
    //             route: 'contracts.clients.index'
    //         },
    //     ],
    // },
    // {
    //     roles: [
    //         'show-employee-contracts', 'manage-employee-contracts'
    //     ],
    //     title: 'RH',
    //     icon: 'group',
    //     subtitles: [
    //         {
    //             roles: ['show-employees', 'manage-employees'],
    //             icon: 'badge',
    //             name: 'Colaboradores',
    //             route: 'employees.index'
    //         },
    //     ],
    // },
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
            // {
            //     roles: ['show-clients', 'manage-clients'],
            //     icon: 'business',
            //     name: 'Clientes',
            //     route: 'clients.index'
            // },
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
