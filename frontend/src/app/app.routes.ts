import { Routes } from '@angular/router';

export const routes: Routes = [
  { path: '', redirectTo: 'address-list', pathMatch: 'full' },
  {
    path: 'address-list',
    loadComponent: () => import('./features/address-list/address-list').then((m) => m.AddressList),
  },
  {
    path: '**',
    redirectTo: 'address-list',
  },
];
