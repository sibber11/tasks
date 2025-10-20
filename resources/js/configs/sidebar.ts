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
  { label: 'Task', to: '#', icon: 'lucide:copy' },
  { label: 'Forms', to: '#', icon: 'lucide:file-text' },
  { label: 'Tables', to: '#', icon: 'lucide:table' },
  { label: 'Pages', to: '#', icon: 'lucide:files' },
  { label: 'SUPPORT', isHeader: true},
  { label: 'Chat', to: '#', icon: 'lucide:book-open' },
  { label: 'Email', to: '#', icon: 'lucide:book-open' },
  { label: 'Invoice', to: '#', icon: 'lucide:help-circle' },
  { label: 'Others', isHeader: true},
  { label: 'Charts', to: '#', icon: 'lucide:help-circle' },
  { label: 'UI Elements', to: '#', icon: 'lucide:help-circle' },
  { label: 'Authentication', to: '#', icon: 'lucide:help-circle' },
]
