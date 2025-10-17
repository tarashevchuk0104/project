import { inject, Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import environment from '../../../environments/environment';
import { MatSnackBar } from '@angular/material/snack-bar';

@Injectable({
  providedIn: 'root',
})
export abstract class BaseApiService {
  protected http = inject(HttpClient);
  protected snackBar = inject(MatSnackBar);

  baseUrl = environment.baseUrl;
}
