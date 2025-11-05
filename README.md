# 🔄 MNS Workflow - Ajuste Inteligente de Datas para Perfex CRM

[![Version](https://img.shields.io/badge/version-1.1.0-blue.svg)](https://github.com/mnssocial/mns_workflow_perfexcrm)
[![Perfex CRM](https://img.shields.io/badge/Perfex%20CRM-3.2.0+-green.svg)](https://www.perfexcrm.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4+-purple.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-Proprietary-red.svg)](LICENSE)

> Módulo para Perfex CRM que ajusta automaticamente as datas das tarefas ao copiar projetos, mantendo os dias da semana originais e respeitando os limites do projeto.

---

## 🎯 Problema Resolvido

Ao copiar projetos no Perfex CRM entre meses diferentes, as tarefas ficam com **datas incorretas** porque:
- O sistema apenas soma dias, sem considerar os dias da semana
- Tarefas podem começar antes do início do projeto
- Tarefas podem terminar depois do prazo final

### Exemplo do Problema

**Projeto Original (Outubro/2024):**
```
Início: 01/10/2024 (Terça-feira)
Tarefa: Vence em 08/10/2024 (Terça-feira)
```

**Ao copiar para Novembro/2024 (Sem o módulo):**
```
Início: 01/11/2024 (Sexta-feira)
Tarefa: Vence em 08/11/2024 (Sexta-feira) ❌ ERRADO!
Pior: Pode vencer em 29/10/2024 (ANTES do início!) ❌
```

**Com MNS Workflow:**
```
Início: 01/11/2024 (Sexta-feira)
Tarefa: Vence em 05/11/2024 (Terça-feira) ✅ CORRETO!
Sempre dentro dos limites: 01/11 a 30/11 ✅
```

---

## ✨ Funcionalidades

- ✅ **Automático** - Funciona ao copiar projetos, sem necessidade de configuração
- ✅ **Inteligente** - Mantém os mesmos dias da semana das tarefas originais
- ✅ **Seguro** - Garante que tarefas fiquem dentro dos limites do projeto
- ✅ **Rastreável** - Registra todos os ajustes no Activity Log
- ✅ **Compatível** - Funciona com qualquer versão do Perfex CRM 3.2.0+

---

## 📦 Instalação

### Método 1: Download Direto

1. Baixe a última versão: [Download ZIP](https://github.com/mnssocial/mns_workflow_perfexcrm/archive/refs/heads/main.zip)
2. Extraia para `seu-perfex/modules/mns_workflow/`
3. Acesse: **Setup → Modules**
4. Encontre **"MNS Workflow"**
5. Clique em **Install** e depois em **Activate**

### Método 2: Git Clone

```bash
cd seu-perfex/modules/
git clone https://github.com/mnssocial/mns_workflow_perfexcrm.git mns_workflow
```

Depois ative em **Setup → Modules**

---

## 🚀 Uso

### Passo a Passo

1. Crie ou abra um projeto existente
2. Clique em **"Copy Project"**
3. Configure:
   - Nome do novo projeto
   - Data de início
   - Data de fim (deadline)
   - Marque ✅ **"Copy Tasks"**
4. Clique em **"Copy"**
5. ✨ **Pronto!** As tarefas serão ajustadas automaticamente

### Verificação

Acesse **Admin → Activity Log** e procure por `"MNS Workflow"` para ver os ajustes realizados.

---

## 🧮 Como Funciona

O módulo usa um algoritmo inteligente que:

1. **Calcula a diferença** em dias entre o início do projeto antigo e a data da tarefa
2. **Aplica essa diferença** ao novo projeto
3. **Ajusta o dia da semana** para manter o mesmo da tarefa original
4. **Valida os limites:**
   - Se a data ficar antes do início → ajusta para o próximo dia válido
   - Se a data passar do prazo → ajusta para o último dia do projeto

### Exemplo Prático

```php
Tarefa antiga: 15/10/2024 (Terça) - Projeto: 01/10 a 31/10
Nova competência: 01/11/2024 a 30/11/2024

Cálculo:
1. Diferença: 15/10 - 01/10 = 14 dias
2. Aplicar: 01/11 + 14 dias = 15/11 (Sexta)
3. Ajustar dia: 15/11 → 12/11 (Terça) ✅
4. Validar: 01/11 ≤ 12/11 ≤ 30/11 ✅
```

---

## 📖 Documentação

- **[README.md](README.md)** - Documentação técnica completa
- **[INSTALACAO.md](INSTALACAO.md)** - Guia de instalação detalhado
- **[EXEMPLO.md](EXEMPLO.md)** - Casos práticos com calendários
- **[TESTE_VALIDACAO.md](TESTE_VALIDACAO.md)** - Guia de testes
- **[CHANGELOG.md](CHANGELOG.md)** - Histórico de versões

---

## 🎬 Demonstração

### Antes vs Depois

| Cenário | Sem Módulo | Com MNS Workflow |
|---------|-----------|------------------|
| Dia da semana | ❌ Muda | ✅ Mantém |
| Data antes do início | ❌ Pode acontecer | ✅ Ajusta automaticamente |
| Data depois do fim | ❌ Pode acontecer | ✅ Ajusta para o limite |
| Logs | ❌ Nenhum | ✅ Detalhados |

---

## 🔧 Requisitos

- **Perfex CRM:** 3.2.0 ou superior
- **PHP:** 7.4 ou superior
- **MySQL:** 5.7 ou superior
- **Módulos PHP:** DateTime (nativo)

---

## 📊 Estrutura do Projeto

```
mns_workflow/
├── mns_workflow.php              # Arquivo principal com hooks
├── install.php                   # Script de instalação
├── helpers/
│   └── workflow_helper.php       # Lógica de ajuste de datas
├── README.md                     # Documentação técnica
├── INSTALACAO.md                 # Guia de instalação
├── EXEMPLO.md                    # Exemplos práticos
├── TESTE_VALIDACAO.md            # Guia de testes
├── CHANGELOG.md                  # Histórico de versões
└── TEST.php                      # Teste visual (opcional)
```

---

## 🧪 Testes

Execute o teste básico:

```bash
# 1. Criar projeto teste
# 2. Adicionar tarefas
# 3. Copiar para outro mês
# 4. Verificar datas ajustadas
# 5. Ver logs em Activity Log
```

Veja o [TESTE_VALIDACAO.md](TESTE_VALIDACAO.md) para guia completo.

---

## 🐛 Problemas Conhecidos

Nenhum problema crítico conhecido na v1.1.0.

Para reportar bugs: [Issues](https://github.com/mnssocial/mns_workflow_perfexcrm/issues)

---

## 🗺️ Roadmap

### v1.2.0 (Planejado)
- [ ] Interface de configuração no admin
- [ ] Opção de desabilitar para projetos específicos
- [ ] Relatório de ajustes realizados

### v1.3.0 (Futuro)
- [ ] Suporte a feriados
- [ ] Configuração de dias úteis
- [ ] Ajuste de marcos (milestones)

---

## 📝 Changelog

### [1.1.0] - 2024-11-05
- 🔧 Corrigido: Tarefas não podem mais começar antes do início do projeto
- 🔧 Corrigido: Tarefas não podem mais terminar depois do prazo
- ✨ Melhorado: Logs mais detalhados com nome das tarefas

### [1.0.0] - 2024-11-05
- 🎉 Lançamento inicial
- ✨ Ajuste automático de datas mantendo dias da semana

Veja o [CHANGELOG.md](CHANGELOG.md) completo.

---

## 👥 Autores

**Lucas Vasconcelos - MNS**
- Website: [mns.marketing](https://mns.marketing)
- Email: contato@mns.marketing

---

## 📄 Licença

Este módulo é proprietário da **MNS Marketing**.

Todos os direitos reservados © 2024 MNS Marketing.

---

## 🤝 Contribuindo

Este é um projeto proprietário. Para sugestões ou reportar bugs, abra uma [Issue](https://github.com/mnssocial/mns_workflow_perfexcrm/issues).

---

## 💡 Suporte

- **Documentação:** [README.md](README.md)
- **Issues:** [GitHub Issues](https://github.com/mnssocial/mns_workflow_perfexcrm/issues)
- **Email:** contato@mns.marketing
- **Website:** [mns.marketing](https://mns.marketing)

---

## ⭐ Mostre seu Apoio

Se este módulo te ajudou, dê uma ⭐ no repositório!

---

## 🔗 Links Úteis

- [Perfex CRM](https://www.perfexcrm.com/)
- [Documentação Perfex CRM](https://help.perfexcrm.com/)
- [MNS Marketing](https://mns.marketing)

---

<div align="center">

**Feito com ❤️ por [MNS Marketing](https://mns.marketing)**

</div>
