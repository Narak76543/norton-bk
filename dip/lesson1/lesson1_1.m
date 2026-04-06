
A = imread('s26.webp');
[m n] = size(A);
storage_a = 0;
for i = 1:384
    for j = 1:512
        clc;
        result = A(i,j);
        storage_a (i,j) = result;
        disp(storage_a);
        end
end


