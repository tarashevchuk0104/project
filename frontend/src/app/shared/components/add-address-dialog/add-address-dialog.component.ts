import { Component, inject } from '@angular/core';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { MatError, MatFormField, MatInput, MatLabel } from '@angular/material/input';
import { MatButton } from '@angular/material/button';
import { AddressService } from '../../../core/api/address/address.service';
import { CreateAddressRequest } from '../../../core/interfaces/address/requests/create-address-request.interface';
import {
  MatDialogActions,
  MatDialogClose,
  MatDialogContent,
  MatDialogRef,
  MatDialogTitle,
} from '@angular/material/dialog';

@Component({
  selector: 'app-add-address-dialog',
  templateUrl: './add-address-dialog.component.html',
  styleUrls: ['./add-address-dialog.component.scss'],
  imports: [
    ReactiveFormsModule,
    MatInput,
    MatLabel,
    MatFormField,
    MatError,
    MatButton,
    MatDialogActions,
    MatDialogContent,
    MatDialogTitle,
    MatDialogClose,
  ],
})
export class AddAddressDialog {
  fb = inject(FormBuilder);
  addressService = inject(AddressService);
  dialogRef = inject(MatDialogRef);

  addressForm = this.fb.group({
    buildingName: [''],
    street: [
      '',
      [Validators.required, Validators.pattern(/^(?:(?:\d+\.?\d*\s[\w\s]+,?\s)?\d+\s[\w\s]+)$/)],
    ],
    town: ['', [Validators.required]],
    county: ['', Validators.pattern(/^(Co\.|County)\s[\w\s]+$/)],
    postcode: ['', [Validators.required, Validators.pattern(/^BT\d{1,2} \d[a-zA-Z]{2}$/)]],
  });

  onSubmit(): void {
    const { buildingName, street, town, county, postcode } = this.addressForm.value;

    if (!this.addressForm.valid) {
      this.addressForm.markAllAsTouched();
      return;
    }

    const newAddress: CreateAddressRequest = {
      street: (street || '').trim(),
      town: (town || '').trim(),
      postcode: (postcode || '').trim(),
      ...(buildingName ? { buildingName } : {}),
      ...(county ? { county } : {}),
    };

    this.addressService.sendAddress(newAddress).subscribe(() => {
      this.dialogRef.close();
    });
  }
}
