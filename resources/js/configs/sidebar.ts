import { MenuItem } from "@/types";

export const items: MenuItem[] = [
  { label: 'MENU', isHeader: true },
  {
    label: 'Dashboard', to: '#', icon: 'mage:dashboard',
    children: [
      { label: 'Ecommerce', to: '#', isActive: true },
      { label: 'Analytics', to: '#' },
      { label: 'Marketing', to: '#' },
      { label: 'CRM', to: '#' },
      { label: 'Stocks', to: '#', badge: { text: 'New', class: 'bg-[#ECF3FF] text-[#465FFF]' } },
    ]
  },
  { label: 'Calendar', to: '#', icon: 'lucide:calendar' },
  { label: 'User Profile', to: '#', icon: 'lucide:circle-user' },
  { label: 'Task', to: '#', icon: 'lucide:copy',
    children: [
      { label: 'Task List', to: '#' },
      { label: 'Kanban Board', to: '#' },
    ]
  },
  { label: 'Forms', to: '#', icon: 'lucide:file-text',
    children: [
      { label: 'Form Elements', to: '#' },
      { label: 'Form Layouts', to: '#' },
      { label: 'Form Validation', to: '#' },
    ]
  },
  { label: 'Tables', to: '#', icon: 'lucide:table',
    children: [
      { label: 'Basic Tables', to: '#' },
      { label: 'Data Tables', to: '#' },
      { label: 'Responsive Tables', to: '#' },
    ]
  },
  { label: 'Pages', to: '#', icon: 'lucide:files',
    children: [
      { label: 'Profile', to: '#' },
      { label: 'Settings', to: '#' },
      { label: 'Pricing', to: '#' },
      { label: 'FAQ', to: '#' },
    ]
  },
  { label: 'SUPPORT', isHeader: true},
  { label: 'Chat', to: '#', icon: 'ep:chat-dot-round' },
  { label: 'Email', to: '#', icon: 'ic:outline-email' },
  { label: 'Invoice', to: '#', icon: 'tabler:file-invoice' },
  { label: 'Others', isHeader: true},
  { label: 'Charts', to: '#', icon: 'mage:chart-25' },
  { label: 'UI Elements', to: '#', icon: 'humbleicons:box' },
  { label: 'Authentication', to: '#', icon: 'lineicons:plug-1' },
]
