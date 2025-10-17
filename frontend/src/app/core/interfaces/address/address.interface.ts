export interface Address {
  id: number;
  buildingName?: string;
  street: string;
  town: string;
  county?: string;
  postcode: string;
}
