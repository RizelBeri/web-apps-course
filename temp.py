import numpy as np

def f(x):
    return np.sin(x**2 - 2*x) / x**2

a, b, eps = 2, 4, 1e-6

# вузли та коефіцієнти Гауса для n = 3 (з таблиці)
d = np.array([-0.77459667, 0.0, 0.77459667])
D = np.array([5/9, 8/9, 5/9])

def gauss(a, b, verbose=False):
    x = (a + b)/2 + (b - a)/2 * d   # x = (b+a)/2 + (b-a)/2 * t
    C = (b - a)/2 * D
    y = f(x)
    if verbose:
        for j in range(3):
            print(f"{j+1}  x={x[j]:.5f}  y={y[j]:.5f}  C={C[j]:.5f}  C*y={C[j]*y[j]:.5f}")
    return np.sum(C * y)

def composite(m, verbose=False):
    h = (b - a) / m
    return sum(gauss(a + i*h, a + (i+1)*h, verbose) for i in range(m))

m = 1
I1 = composite(m, verbose=True)
while True:
    m *= 2
    I2 = composite(m)
    err = abs(I2 - I1) / 63          # правило Рунге: 2^(2n) - 1 = 63
    print(f"m={m:3d}  I1={I1:.8f}  I2={I2:.8f}  err={err:.2e}")
    if err < eps:
        break
    I1 = I2

I = I2 + (I2 - I1) / 63
print(f"I = {I:.7f}, eps = {err:.1e}")