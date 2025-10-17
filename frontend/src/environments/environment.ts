import { version } from '../../package.json';

const environment = {
  production: false,
  baseUrl: 'http://localhost:8080/api',
  version: version,
};

export default environment;
