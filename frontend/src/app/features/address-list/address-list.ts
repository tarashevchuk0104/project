import { Component, DestroyRef, inject, OnInit, signal } from '@angular/core';
import { AddressService } from '../../core/api/address/address.service';
import { MatDialog } from '@angular/material/dialog';
import { AddAddressDialog } from '../../shared/components/add-address-dialog/add-address-dialog.component';
import { MatButton } from '@angular/material/button';
import { takeUntilDestroyed } from '@angular/core/rxjs-interop';

@Component({
  selector: 'app-address-list',
  imports: [MatButton],
  templateUrl: './address-list.html',
  styleUrl: './address-list.scss',
})
export class AddressList implements OnInit {
  addressService = inject(AddressService);
  dialog = inject(MatDialog);
  destroyRef = inject(DestroyRef);

  addressList = signal<string[]>([]);

  ngOnInit(): void {
    this.getAddressList();
  }

  onAddAddress(): void {
    this.dialog
      .open(AddAddressDialog, {
        maxWidth: '600px',
        minWidth: '300px',
        width: '95%',
      })
      .afterClosed()
      .pipe(takeUntilDestroyed(this.destroyRef))
      .subscribe(() => {
        this.getAddressList();
      });
  }

  private getAddressList(): void {
    this.addressService.getAddressList().subscribe((res) => {
      this.addressList.set(res);
    });
  }
}
