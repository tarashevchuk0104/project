import { Injectable } from '@angular/core';
import { BaseApiService } from '../../abstracts/base-api.service';
import { catchError, Observable, tap } from 'rxjs';
import { CreateAddressRequest } from '../../interfaces/address/requests/create-address-request.interface';
import { Address } from '../../interfaces/address/address.interface';

@Injectable({
  providedIn: 'root',
})
export class AddressService extends BaseApiService {
  sendAddress(address: CreateAddressRequest):Observable<Address> {
    return this.http.post<Address>(`${this.baseUrl}/addresses`, address).pipe(
      tap(() => {
        this.snackBar.open('Address successfully added!', 'Close', {
          duration: 3000,
        });
      }),
      catchError((error) => {
        this.snackBar.open('Error or saving address, please try again', 'Close', {
          duration: 3000,
        });
        throw error;
      })
    );
  }

  getAddressList(): Observable<string[]> {
    return this.http.get<string[]>(`${this.baseUrl}/addresses`);
  }
}
