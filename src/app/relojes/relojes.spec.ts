import { ComponentFixture, TestBed } from '@angular/core/testing';
import { Relojes } from './relojes';

describe('Relojes', () => {
  let component: Relojes;
  let fixture: ComponentFixture<Relojes>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [Relojes],
    }).compileComponents();

    fixture = TestBed.createComponent(Relojes);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
